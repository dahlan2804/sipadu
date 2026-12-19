<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintStatusHistory;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ComplaintService
{
    /**
     * Menyimpan pengaduan baru beserta lampiran dan riwayat status awal.
     *
     * Pengaduan boleh dikirim tanpa akun: pada kasus itu $user bernilai null
     * dan identitas pelapor diambil dari data reporter_*.
     *
     * @param  array<int, UploadedFile>  $files
     */
    public function create(?User $user, array $data, array $files = []): Complaint
    {
        return DB::transaction(function () use ($user, $data, $files) {
            $complaint = Complaint::create([
                'ticket_number' => Complaint::generateTicketNumber(),
                'user_id' => $user?->id,
                'reporter_name' => $user ? null : ($data['nama_pelapor'] ?? null),
                'reporter_nim' => $user ? null : ($data['nim'] ?? null),
                'reporter_email' => $user ? null : ($data['email'] ?? null),
                'category_id' => $data['category_id'],
                'judul' => $this->susunJudul($data['category_id'], $data['lokasi'] ?? null),
                'lokasi' => $data['lokasi'] ?? null,
                'tanggal_kejadian' => $data['tanggal_kejadian'] ?? null,
                'deskripsi' => $data['deskripsi'],
                'is_anonymous' => ($data['identitas'] ?? 'terbuka') === 'anonim',
                'status' => Complaint::STATUS_MENUNGGU,
            ]);

            foreach ($files as $file) {
                // Disimpan pada disk privat: hanya bisa diakses lewat route ber-otorisasi.
                $path = $file->store("complaints/{$complaint->id}", 'local');

                $complaint->attachments()->create([
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
                    'file_size' => $file->getSize(),
                ]);
            }

            $complaint->histories()->create([
                'user_id' => $user?->id,
                'status_from' => null,
                'status_to' => Complaint::STATUS_MENUNGGU,
                'catatan' => $user
                    ? 'Pengaduan dikirim oleh mahasiswa dan menunggu verifikasi admin.'
                    : 'Pengaduan dikirim tanpa akun dan menunggu verifikasi admin.',
            ]);

            if ($user) {
                $this->notify(
                    $user,
                    'Pengaduan berhasil dikirim',
                    "Pengaduan {$complaint->ticket_number} telah diterima dan sedang menunggu verifikasi.",
                    route('tracking.index'),
                    'bi-send-check',
                );
            }

            return $complaint;
        });
    }

    /**
     * Judul pengaduan disusun otomatis dari kategori dan lokasi karena
     * pelapor tidak lagi mengisi judul secara manual. Lokasi bersifat
     * opsional sehingga judul bisa hanya berisi nama kategori.
     */
    private function susunJudul(int $categoryId, ?string $lokasi): string
    {
        $kategori = Category::whereKey($categoryId)->value('nama') ?? 'Pengaduan';
        $lokasi = trim((string) $lokasi);

        return Str::limit($lokasi === '' ? $kategori : "{$kategori} - {$lokasi}", 180);
    }

    /**
     * Admin memverifikasi pengaduan sehingga masuk ke tahap peninjauan.
     */
    public function verify(Complaint $complaint, User $admin, ?string $catatan = null): void
    {
        DB::transaction(function () use ($complaint, $admin, $catatan) {
            $from = $complaint->status;

            $complaint->forceFill([
                'status' => Complaint::STATUS_DITINJAU,
                'verified_by' => $admin->id,
                'verified_at' => now(),
                'handled_by' => $complaint->handled_by ?? $admin->id,
                'alasan_penolakan' => null,
            ])->save();

            $this->recordHistory(
                $complaint,
                $admin,
                $from,
                Complaint::STATUS_DITINJAU,
                $catatan ?: 'Pengaduan telah diverifikasi dan sedang ditinjau.',
            );

            ActivityLogger::record(
                'Verifikasi pengaduan',
                "Admin memverifikasi pengaduan {$complaint->ticket_number}.",
                $complaint,
                $admin,
            );
        });
    }

    /**
     * Mengubah status pengaduan ke tahap berikutnya.
     */
    public function changeStatus(Complaint $complaint, User $admin, string $status, ?string $catatan = null): void
    {
        DB::transaction(function () use ($complaint, $admin, $status, $catatan) {
            $from = $complaint->status;

            $complaint->forceFill([
                'status' => $status,
                'handled_by' => $admin->id,
                'selesai_at' => $status === Complaint::STATUS_SELESAI ? now() : null,
                'alasan_penolakan' => $status === Complaint::STATUS_DITOLAK
                    ? ($catatan ?: $complaint->alasan_penolakan)
                    : null,
            ])->save();

            $this->recordHistory(
                $complaint,
                $admin,
                $from,
                $status,
                $catatan ?: 'Status pengaduan diperbarui oleh admin.',
            );

            $this->notifyPelapor(
                $complaint,
                'Status pengaduan diperbarui',
                "Pengaduan {$complaint->ticket_number} kini berstatus: ".Complaint::STATUS_LABELS[$status].'.',
                Complaint::STATUS_ICONS[$status] ?? 'bi-bell',
            );

            ActivityLogger::record(
                'Ubah status pengaduan',
                "Status {$complaint->ticket_number} diubah dari ".($from ?: '-')." menjadi {$status}.",
                $complaint,
                $admin,
            );
        });
    }

    /**
     * Menolak pengaduan disertai alasan yang jelas (wajib).
     */
    public function reject(Complaint $complaint, User $admin, string $alasan): void
    {
        DB::transaction(function () use ($complaint, $admin, $alasan) {
            $from = $complaint->status;

            $complaint->forceFill([
                'status' => Complaint::STATUS_DITOLAK,
                'alasan_penolakan' => $alasan,
                'handled_by' => $admin->id,
                'verified_by' => $complaint->verified_by ?? $admin->id,
                'verified_at' => $complaint->verified_at ?? now(),
            ])->save();

            $this->recordHistory($complaint, $admin, $from, Complaint::STATUS_DITOLAK, $alasan);

            $this->notifyPelapor(
                $complaint,
                'Pengaduan ditolak',
                "Pengaduan {$complaint->ticket_number} ditolak. Alasan: {$alasan}",
                'bi-x-circle',
            );

            ActivityLogger::record(
                'Tolak pengaduan',
                "Pengaduan {$complaint->ticket_number} ditolak. Alasan: {$alasan}",
                $complaint,
                $admin,
            );
        });
    }

    /**
     * Menambahkan tanggapan admin pada pengaduan.
     */
    public function respond(Complaint $complaint, User $admin, string $pesan, bool $internal = false): void
    {
        DB::transaction(function () use ($complaint, $admin, $pesan, $internal) {
            $complaint->responses()->create([
                'user_id' => $admin->id,
                'pesan' => $pesan,
                'is_internal' => $internal,
            ]);

            if (! $internal) {
                $this->notifyPelapor(
                    $complaint,
                    'Tanggapan baru dari admin',
                    "Ada tanggapan baru pada pengaduan {$complaint->ticket_number}.",
                    'bi-chat-left-text',
                );
            }

            ActivityLogger::record(
                'Tanggapan pengaduan',
                "Admin menanggapi pengaduan {$complaint->ticket_number}.",
                $complaint,
                $admin,
            );
        });
    }

    /**
     * Menyimpan riwayat perubahan status.
     */
    private function recordHistory(
        Complaint $complaint,
        ?User $user,
        ?string $from,
        string $to,
        ?string $catatan
    ): ComplaintStatusHistory {
        return $complaint->histories()->create([
            'user_id' => $user?->id,
            'status_from' => $from,
            'status_to' => $to,
            'catatan' => $catatan,
        ]);
    }

    /**
     * Mengirim notifikasi in-app kepada pelapor bila ia memiliki akun.
     * Pelaporan tanpa akun tidak punya kotak masuk sehingga dilewati.
     */
    private function notifyPelapor(Complaint $complaint, string $judul, string $pesan, string $ikon = 'bi-bell'): void
    {
        $user = $complaint->user;

        if (! $user) {
            return;
        }

        $this->notify($user, $judul, $pesan, route('tracking.index'), $ikon);
    }

    /**
     * Mengirim notifikasi in-app kepada pelapor yang memiliki akun.
     */
    public function notify(User $user, string $judul, string $pesan, ?string $url = null, string $ikon = 'bi-bell'): void
    {
        Notification::create([
            'user_id' => $user->id,
            'judul' => $judul,
            'pesan' => $pesan,
            'url' => $url,
            'ikon' => $ikon,
        ]);
    }
}

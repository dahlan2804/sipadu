<?php

namespace App\Console\Commands;

use App\Models\Complaint;
use App\Support\LokasiKampus;
use Illuminate\Console\Command;

class RapikanLokasiPengaduan extends Command
{
    protected $signature = 'pengaduan:rapikan-lokasi {--terapkan : Simpan perubahan ke database}';

    protected $description = 'Menyesuaikan lokasi pengaduan lama (teks bebas) dengan daftar lokasi kampus yang berlaku.';

    public function handle(): int
    {
        $perubahan = [];
        $sudahSesuai = 0;

        Complaint::query()
            ->whereNotNull('lokasi')
            ->orderBy('id')
            ->each(function (Complaint $complaint) use (&$perubahan, &$sudahSesuai) {
                $baru = LokasiKampus::normalisasi($complaint->lokasi);

                if ($baru === null || $baru === $complaint->lokasi) {
                    $sudahSesuai++;

                    return;
                }

                $perubahan[] = [$complaint->id, $complaint->lokasi, $baru];
            });

        if ($perubahan === []) {
            $this->info("Semua {$sudahSesuai} lokasi pengaduan sudah sesuai daftar.");

            return self::SUCCESS;
        }

        $this->table(['ID', 'Lokasi lama', 'Lokasi baru'], $perubahan);

        if (! $this->option('terapkan')) {
            $this->comment(count($perubahan).' lokasi akan diubah. Jalankan ulang dengan --terapkan untuk menyimpan.');
            $this->line("{$sudahSesuai} lokasi sudah sesuai dan dibiarkan.");

            return self::SUCCESS;
        }

        foreach ($perubahan as [$id, , $baru]) {
            // Lewat query builder agar updated_at pengaduan lama tidak berubah.
            Complaint::whereKey($id)->toBase()->update(['lokasi' => $baru]);
        }

        $this->info(count($perubahan).' lokasi pengaduan diperbarui; '.$sudahSesuai.' lokasi sudah sesuai.');

        return self::SUCCESS;
    }
}

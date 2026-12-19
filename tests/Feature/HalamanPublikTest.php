<?php

namespace Tests\Feature;

use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanPublikTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CategorySeeder::class);
    }

    public function test_beranda_dapat_dibuka(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_halaman_login_lapor_dan_lacak_dapat_dibuka(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/lapor')->assertOk();
        $this->get('/lacak')->assertOk();
        $this->get('/tentang')->assertOk();
    }

    public function test_tamu_dapat_mengirim_pengaduan_tanpa_akun(): void
    {
        $kategori = \App\Models\Category::query()->firstOrFail();

        $response = $this->post('/lapor', [
            'category_id' => $kategori->id,
            'deskripsi' => 'Lampu penerangan di depan gedung utama mati sejak tiga hari terakhir sehingga area menjadi gelap pada malam hari.',
            'identitas' => 'terbuka',
            'nama_pelapor' => 'Pelapor Uji',
            'email' => 'pelapor.uji@stmikharmapalariau.ac.id',
            'setuju' => '1',
        ]);

        $complaint = \App\Models\Complaint::query()->firstOrFail();

        $response->assertRedirect(route('tracking.result', $complaint->ticket_number));
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'reporter_email' => 'pelapor.uji@stmikharmapalariau.ac.id',
        ]);
    }

    public function test_pelapor_tamu_dapat_menilai_setelah_tiket_terverifikasi(): void
    {
        $kategori = \App\Models\Category::query()->firstOrFail();

        $complaint = \App\Models\Complaint::create([
            'ticket_number' => \App\Models\Complaint::generateTicketNumber(),
            'reporter_name' => 'Pelapor Uji',
            'reporter_email' => 'pelapor.uji@stmikharmapalariau.ac.id',
            'category_id' => $kategori->id,
            'judul' => 'Lampu jalan mati',
            'deskripsi' => 'Lampu penerangan di depan gedung utama mati sejak tiga hari terakhir.',
            'status' => \App\Models\Complaint::STATUS_SELESAI,
            'selesai_at' => now(),
        ]);

        // Sesi pelacakan belum ada, jadi penilaian harus ditolak.
        $this->post(route('tracking.rating', $complaint->ticket_number), ['nilai' => 5])
            ->assertForbidden();

        $this->withSession(['tracked_tickets' => [$complaint->ticket_number => now()->timestamp]])
            ->post(route('tracking.rating', $complaint->ticket_number), [
                'nilai' => 5,
                'komentar' => 'Cepat dan jelas.',
            ])
            ->assertRedirect(route('tracking.result', $complaint->ticket_number));

        $this->assertDatabaseHas('ratings', [
            'complaint_id' => $complaint->id,
            'user_id' => null,
            'nilai' => 5,
        ]);
    }

    public function test_pengaduan_tanpa_deskripsi_ditolak(): void
    {
        $this->from('/lapor')
            ->post('/lapor', ['identitas' => 'anonim'])
            ->assertRedirect('/lapor')
            ->assertSessionHasErrors(['category_id', 'deskripsi', 'email', 'setuju']);

        $this->assertDatabaseCount('complaints', 0);
    }
}

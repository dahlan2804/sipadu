<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Daftar lokasi/ruangan kampus yang bisa dipilih pelapor.
 *
 * Disusun dari ruangan dan fasilitas kampus yang dikelompokkan per lantai:
 * Lantai Dasar (ruang dosen, kaprodi, rektor, ruang 106, ruang 107, gudang,
 * kamar mandi), Lantai 1 (perpustakaan, laboratorium komputer, ruang sholat,
 * ruang 206-208, kamar mandi), dan Lantai 2 (ruang 303, ruang 304).
 *
 * Bila kampus menambah/mengganti gedung atau fasilitas, cukup ubah
 * daftar di bawah; pilihan pada form pengaduan mengikuti otomatis.
 */
class LokasiKampus
{
    /**
     * Pilihan untuk lokasi yang tidak tercakup daftar. Dipakai juga sebagai
     * nilai cadangan saat merapikan data lokasi lama.
     */
    public const LAINNYA = 'Lokasi lain (jelaskan pada deskripsi)';

    public const OPSI = [
        'Lantai Dasar' => [
            'Ruang Dosen',
            'Ruang Kaprodi',
            'Ruang Rektor',
            'Ruang 106',
            'Ruang 107',
            'Gudang',
            'Kamar Mandi Lantai Dasar',
        ],
        'Lantai 1' => [
            'Perpustakaan',
            'Ruang Lab Komputer',
            'Ruang Sholat',
            'Ruang 206',
            'Ruang 207',
            'Ruang 208',
            'Kamar Mandi Lantai 1',
        ],
        'Lantai 2' => [
            'Ruang 303',
            'Ruang 304',
        ],
        'Lainnya' => [
            self::LAINNYA,
        ],
    ];

    /**
     * Padanan teks bebas lama yang tidak bisa dikenali dari namanya saja.
     * Kunci ditulis huruf kecil.
     */
    public const LEGACY_ALIAS = [
        'gedung a' => 'Ruang 106',
        'gedung b' => 'Ruang 207',
        'gedung c' => 'Ruang 208',
        'gedung d' => 'Ruang 304',
        'ruang baca' => 'Perpustakaan',
        'laboratorium 1' => 'Ruang Lab Komputer',
        'laboratorium 2' => 'Ruang Lab Komputer',
        'lab komputer' => 'Ruang Lab Komputer',
        'toilet' => 'Kamar Mandi Lantai 1',
    ];

    /**
     * Daftar datar seluruh lokasi, dipakai untuk validasi.
     *
     * @return array<int, string>
     */
    public static function semua(): array
    {
        return array_merge(...array_values(self::OPSI));
    }

    /**
     * Daftar lokasi berkelompok untuk ditampilkan sebagai optgroup.
     *
     * @return array<string, array<int, string>>
     */
    public static function opsi(): array
    {
        return self::OPSI;
    }

    /**
     * Versi pendek untuk tabel/daftar: keterangan dalam tanda kurung (petunjuk
     * pengisian, mis. pada "Lokasi lain") dibuang agar baris tabel tetap
     * ringkas. Nilai lengkapnya tetap dipakai di form dan halaman detail.
     */
    public static function labelRingkas(?string $lokasi): ?string
    {
        if ($lokasi === null || trim($lokasi) === '') {
            return null;
        }

        $ringkas = trim(preg_replace('/\s*\([^)]*\)\s*$/u', '', $lokasi) ?? '');

        return $ringkas !== '' ? $ringkas : $lokasi;
    }

    /**
     * Keterangan pengisian yang tertulis dalam tanda kurung di akhir nilai
     * lokasi, mis. "Jelaskan pada deskripsi" pada pilihan "Lokasi lain".
     * Dipakai sebagai catatan kecil di bawah nilai lokasi karena label
     * ringkas membuang bagian ini.
     */
    public static function keterangan(?string $lokasi): ?string
    {
        if (preg_match('/\(([^)]*)\)\s*$/u', (string) $lokasi, $cocok) !== 1) {
            return null;
        }

        return Str::ucfirst(trim($cocok[1])) ?: null;
    }

    /**
     * Mengubah lokasi teks bebas (data lama) menjadi salah satu pilihan resmi.
     *
     * Urutan pencocokan: nama resmi (tanpa peduli huruf besar/kecil), alias
     * khusus, lalu nama resmi yang menjadi awal teks — sehingga
     * "Ruang 207, Lantai 1" menjadi "Ruang 207" dan "Perpustakaan Lantai 1"
     * menjadi "Perpustakaan". Teks yang tetap tidak dikenali diarahkan ke
     * pilihan "Lokasi lain" agar tidak ada lokasi karangan.
     */
    public static function normalisasi(?string $lokasi): ?string
    {
        $asli = trim(preg_replace('/\s+/u', ' ', (string) $lokasi) ?? '');

        if ($asli === '') {
            return null;
        }

        $kunci = Str::lower($asli);

        $resmi = [];
        foreach (self::semua() as $nama) {
            $resmi[Str::lower($nama)] = $nama;
        }

        if (isset($resmi[$kunci])) {
            return $resmi[$kunci];
        }

        if (isset(self::LEGACY_ALIAS[$kunci])) {
            return self::LEGACY_ALIAS[$kunci];
        }

        $cocok = null;
        foreach ($resmi as $awalan => $nama) {
            if (str_starts_with($kunci, $awalan.' ') || str_starts_with($kunci, $awalan.',')) {
                if ($cocok === null || strlen($awalan) > strlen(Str::lower($cocok))) {
                    $cocok = $nama;
                }
            }
        }

        return $cocok ?? self::LAINNYA;
    }
}

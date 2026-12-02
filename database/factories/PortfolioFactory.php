<?php

namespace Database\Factories;

use App\Models\Portfolio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Proyek contoh bertema pekerjaan (keuangan, administrasi, dan data) yang berstatus
 * "Konsep". Proyek nyata (TARA dan Garuda Bersinar) ditulis langsung di PortfolioSeeder.
 *
 * @extends Factory<Portfolio>
 */
class PortfolioFactory extends Factory
{
    protected $model = Portfolio::class;

    /** Pasangan judul dan deskripsi, dipilih tanpa pengulangan agar slug tidak bentrok. */
    private const IDEAS = [
        ['Pelacak UP dan TUP Satuan Kerja', 'Mencatat posisi uang persediaan, pengisian kembali, dan sisa dana agar bendahara tahu kapan harus mengajukan penggantian.'],
        ['Rekonsiliasi Realisasi Anggaran Bulanan', 'Mencocokkan catatan bendahara dengan laporan realisasi sistem, lalu menandai selisih yang perlu ditelusuri.'],
        ['Penghitung Uang Harian Perjalanan Dinas', 'Menghitung uang harian, transportasi, dan penginapan per peserta berdasarkan tujuan dan lama perjalanan.'],
        ['Arsip Digital SPJ Kegiatan', 'Menyimpan kuitansi, daftar hadir, dan bukti pendukung per kegiatan dengan daftar periksa kelengkapan.'],
        ['Dasbor Capaian Pendampingan', 'Ringkasan jumlah pemantauan yang selesai, terlambat, dan belum waktunya, tanpa menampilkan identitas peserta.'],
        ['Pengingat Jatuh Tempo Pelaporan', 'Mengingatkan batas waktu laporan bulanan dan triwulanan kepada penanggung jawab tiap pekerjaan.'],
        ['Generator Surat Tugas', 'Menyusun surat tugas dari data peserta dan agenda kegiatan, lengkap dengan nomor surat berurutan.'],
        ['Formulir Pengajuan Kegiatan Daring', 'Formulir bertahap untuk mengajukan rapat atau pelatihan, dengan persetujuan berjenjang dan catatan penolakan.'],
        ['Pemantau Penyerapan Anggaran', 'Grafik penyerapan per bulan dibandingkan target, dengan penanda kegiatan yang belum terserap.'],
        ['Rekap Kehadiran Rapat Hibrida', 'Menggabungkan daftar hadir luring dan daring menjadi satu rekap yang siap dilampirkan pada laporan.'],
        ['Register Persediaan Kantor', 'Mencatat barang masuk, keluar, dan sisa stok alat tulis kantor dengan peringatan stok menipis.'],
        ['Analisis Survei Kepuasan Layanan', 'Mengolah jawaban kuesioner menjadi ringkasan skor per aspek dan daftar saran yang dikelompokkan.'],
        ['Papan Tugas Tim Efektif', 'Papan sederhana untuk membagi tugas pokja, melihat siapa mengerjakan apa, dan kapan tenggatnya.'],
        ['Kalender Kegiatan Direktorat', 'Kalender bersama berisi rapat, pelatihan, dan perjalanan dinas agar jadwal tidak bertabrakan.'],
    ];

    public function definition(): array
    {
        [$title, $description] = fake()->unique()->randomElement(self::IDEAS);

        return [
            'title' => $title,
            // Slug diisi otomatis oleh trait GeneratesSlug dari judul.
            'subtitle' => null,
            'description' => $description,
            'type' => 'study',
            'status' => 'Konsep',
            'role' => fake()->randomElement(['Perancang', 'Perancang dan pengembang']),
            'project_url' => null,
            'image' => null,
            // Sebelum proyek nyata (Maret 2026 ke atas), sehingga proyek nyata tampil lebih dulu.
            'project_date' => fake()->dateTimeBetween('2025-06-01', '2026-02-28')->format('Y-m-d'),
            'details' => null,
        ];
    }
}

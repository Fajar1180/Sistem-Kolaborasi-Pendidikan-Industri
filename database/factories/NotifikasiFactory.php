<?php

namespace Database\Factories;

use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notifikasi>
 */
class NotifikasiFactory extends Factory
{
    protected $model = Notifikasi::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'judul' => fake()->randomElement([
                'Pengajuan magang disetujui dosen',
                'Pendaftaran diteruskan ke mitra',
                'Jadwal bimbingan telah diperbarui',
                'Laporan kegiatan perlu dilengkapi',
                'Status pendaftaran berubah',
                'Ada komentar baru dari pembimbing',
                'Penilaian mitra sudah tersedia',
                'Program magang segera dimulai',
            ]),
            'isi' => fake()->randomElement([
                'Pengajuan magang Anda telah disetujui oleh dosen pembimbing. Silakan pantau tahap seleksi mitra.',
                'Pendaftaran Anda sudah diteruskan ke mitra. Tunggu pengumuman hasil seleksi dari perusahaan.',
                'Jadwal bimbingan Anda telah diperbarui oleh dosen. Periksa halaman bimbingan untuk detailnya.',
                'Laporan kegiatan magang Anda belum lengkap. Segera lengkapi sebelum batas waktu berakhir.',
                'Status pendaftaran magang Anda berubah. Buka halaman pendaftaran untuk melihat keterangan terbaru.',
                'Dosen pembimbing meninggalkan komentar baru pada pengajuan Anda. Segera baca dan tindak lanjuti.',
                'Hasil penilaian dari mitra sudah tersedia. Silakan lihat rekap nilai pada halaman pendaftaran.',
                'Program magang yang Anda ikuti akan segera dimulai. Siapkan berkas dan perlengkapan yang diperlukan.',
            ]),
            'link' => '/dashboard',
            'dibaca_at' => null,
        ];
    }
}

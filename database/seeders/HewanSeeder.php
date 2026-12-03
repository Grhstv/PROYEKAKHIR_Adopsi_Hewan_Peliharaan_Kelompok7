<?php

namespace Database\Seeders;

use App\Models\Hewan;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class HewanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kucing', 'Mochi', 'Kucing Domestik', 'betina', 8, 'Oranye putih', 'Mochi kucing manja yang suka tidur di pangkuan. Sudah terbiasa dengan anak-anak dan hewan lain, cocok untuk keluarga.', true, true, 'tersedia', 'https://images.pexels.com/photos/32557420/pexels-photo-32557420.jpeg'],
            ['kucing', 'Leo', 'Persia', 'jantan', 24, 'Abu-abu', 'Leo tenang dan pemalu, tetapi sangat setia setelah akrab. Perlu disisir bulunya secara rutin.', true, true, 'tersedia', 'https://images.pexels.com/photos/33585484/pexels-photo-33585484.jpeg'],
            ['kucing', 'Nala', 'Anggora', 'betina', 5, 'Putih', 'Nala masih kitten yang aktif dan suka bermain bola. Sudah bisa memakai litter box dengan baik.', true, false, 'tersedia', 'https://images.pexels.com/photos/39495643/pexels-photo-39495643.jpeg'],
            ['kucing', 'Simba', 'Kucing Domestik', 'jantan', 36, 'Cokelat belang', 'Simba kucing rescue yang kini sehat dan sangat ramah. Sudah steril sehingga lebih tenang di rumah.', true, true, 'teradopsi', 'https://images.pexels.com/photos/39040811/pexels-photo-39040811.jpeg'],
            ['anjing', 'Bruno', 'Golden Retriever', 'jantan', 18, 'Emas', 'Bruno ramah dan penuh energi, senang diajak berjalan pagi. Cocok untuk keluarga dengan halaman.', true, false, 'tersedia', 'https://images.pexels.com/photos/16299046/pexels-photo-16299046.jpeg'],
            ['anjing', 'Luna', 'Pomeranian', 'betina', 12, 'Krem', 'Luna kecil dan lincah, mudah dilatih duduk dan memberi salam. Cocok untuk tinggal di apartemen.', true, true, 'tersedia', 'https://images.pexels.com/photos/20680840/pexels-photo-20680840.jpeg'],
            ['anjing', 'Rocky', 'Kampung', 'jantan', 30, 'Hitam putih', 'Rocky anjing lokal yang cerdas dan penjaga rumah yang baik. Dirawat sejak kecil di shelter kami.', true, true, 'tersedia', 'https://images.pexels.com/photos/32080246/pexels-photo-32080246.jpeg'],
            ['kelinci', 'Cloud', 'Holland Lop', 'betina', 6, 'Putih', 'Cloud kelinci lembut yang suka dielus. Makanannya hay, sayuran segar, dan sedikit pelet.', true, false, 'tersedia', 'https://images.pexels.com/photos/13460159/pexels-photo-13460159.jpeg'],
            ['kelinci', 'Choco', 'Anggora', 'jantan', 10, 'Cokelat', 'Choco kelinci berbulu lebat yang tenang. Perlu kandang cukup luas dan sisir bulu mingguan.', false, false, 'tersedia', 'https://images.pexels.com/photos/17949209/pexels-photo-17949209.jpeg'],
            ['burung', 'Kiko', 'Lovebird', 'jantan', 14, 'Hijau kuning', 'Kiko lovebird jinak yang bisa hinggap di jari. Berkicau ceria setiap pagi.', false, false, 'tersedia', 'https://images.pexels.com/photos/39059256/pexels-photo-39059256.jpeg'],
            ['hamster', 'Pico', 'Syrian', 'jantan', 4, 'Cokelat muda', 'Pico hamster aktif di malam hari, suka berlari di roda. Mudah dirawat untuk pemula.', false, false, 'tersedia', 'https://images.pexels.com/photos/10884423/pexels-photo-10884423.jpeg'],
            ['anjing', 'Max', 'Beagle', 'jantan', 20, 'Tricolor', 'Max beagle yang penasaran dan suka mencium segala hal. Sudah diadopsi oleh keluarga baru.', true, true, 'teradopsi', 'https://images.pexels.com/photos/7256826/pexels-photo-7256826.jpeg'],
            ['kucing', 'Poppy', 'Kucing Domestik', 'betina', 10, 'Putih abu-abu', 'Poppy ramah dan mudah beradaptasi. Ia suka duduk di dekat jendela dan bermain dengan tali.', true, true, 'tersedia', 'https://images.pexels.com/photos/35224529/pexels-photo-35224529.jpeg'],
            ['kucing', 'Milo', 'Persia', 'jantan', 15, 'Krem', 'Milo tenang, terbiasa menggunakan litter box, dan menikmati waktu istirahat di tempat yang nyaman.', true, false, 'tersedia', 'https://images.pexels.com/photos/33585483/pexels-photo-33585483.jpeg'],
            ['kucing', 'Boba', 'Kucing Domestik', 'jantan', 7, 'Hitam putih', 'Boba aktif dan suka bermain. Ia sedang mencari keluarga yang punya waktu untuk menemaninya.', false, false, 'tersedia', 'https://images.pexels.com/photos/19511759/pexels-photo-19511759.jpeg'],
            ['anjing', 'Ciko', 'Anjing Kampung', 'jantan', 14, 'Cokelat', 'Ciko bersahabat, senang berjalan santai, dan sudah terbiasa berinteraksi dengan manusia.', true, true, 'tersedia', 'https://images.pexels.com/photos/38221522/pexels-photo-38221522.jpeg'],
            ['anjing', 'Daisy', 'Labrador Mix', 'betina', 9, 'Hitam', 'Daisy ceria dan cepat akrab. Calon adopter diharapkan menyediakan ruang bermain yang aman.', true, false, 'tersedia', 'https://images.pexels.com/photos/30129027/pexels-photo-30129027.jpeg'],
            ['kelinci', 'Momo', 'Holland Lop', 'jantan', 5, 'Putih cokelat', 'Momo lembut dan penasaran. Ia membutuhkan kandang luas, hay, dan waktu bermain setiap hari.', false, false, 'tersedia', 'https://images.pexels.com/photos/35983095/pexels-photo-35983095.jpeg'],
            ['burung', 'Pipit', 'Parkit', 'betina', 11, 'Hijau kuning', 'Pipit lincah dan suka berkicau. Ia perlu kandang bersih serta interaksi rutin dengan pengasuh.', false, false, 'tersedia', 'https://images.pexels.com/photos/18852735/pexels-photo-18852735.jpeg'],
            ['hamster', 'Oreo', 'Syrian', 'betina', 3, 'Cokelat putih', 'Oreo aktif pada malam hari dan senang berlari. Sediakan roda serta alas kandang yang aman.', false, false, 'tersedia', 'https://images.pexels.com/photos/15316903/pexels-photo-15316903.jpeg'],
        ];

        $hargaPerNama = [
            'Mochi' => 350000,
            'Leo' => 1800000,
            'Nala' => 900000,
            'Simba' => 400000,
            'Bruno' => 3500000,
            'Luna' => 2500000,
            'Rocky' => 250000,
            'Cloud' => 250000,
            'Choco' => 300000,
            'Kiko' => 250000,
            'Pico' => 75000,
            'Max' => 2000000,
            'Poppy' => 300000,
            'Milo' => 1700000,
            'Boba' => 250000,
            'Ciko' => 250000,
            'Daisy' => 1000000,
            'Momo' => 250000,
            'Pipit' => 100000,
            'Oreo' => 75000,
        ];

        foreach ($data as [$slug, $nama, $ras, $jk, $umur, $warna, $deskripsi, $vaksin, $steril, $status, $fotoUrl]) {
            $kategori = Kategori::where('slug', $slug)->first();
            if (! $kategori) {
                continue;
            }
            Hewan::updateOrCreate(
                ['nama' => $nama, 'kategori_id' => $kategori->id],
                [
                    'ras' => $ras,
                    'jenis_kelamin' => $jk,
                    'umur_bulan' => $umur,
                    'warna' => $warna,
                    'deskripsi' => $deskripsi,
                    'kesehatan' => $vaksin ? 'Sehat, vaksin lengkap' : 'Sehat, belum divaksin',
                    'sudah_vaksin' => $vaksin,
                    'sudah_steril' => $steril,
                    'status' => $status,
                    'tipe_iklan' => Hewan::BERBAYAR,
                    'harga' => $hargaPerNama[$nama],
                    'kontak_wa' => '085785008669',
                    'foto_url' => $fotoUrl,
                ]
            );
        }
    }
}

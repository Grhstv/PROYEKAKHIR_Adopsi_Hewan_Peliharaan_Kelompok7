<?php

namespace Database\Seeders;

use App\Models\Hewan;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class HewanTambahanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kucing', 'Suki', 'Siamese', 'betina', 9, 'Krem cokelat', 'Suki suka bermain dan mudah mengenali pengasuhnya. Ia mencari rumah yang nyaman dan rutin dirawat.', true, false, 'https://images.pexels.com/photos/38728868/pexels-photo-38728868.jpeg'],
            ['kucing', 'Kuro', 'British Shorthair', 'jantan', 16, 'Abu-abu', 'Kuro tenang dan senang berada di dekat keluarga. Ia sudah terbiasa menggunakan litter box.', true, true, 'https://images.pexels.com/photos/16412582/pexels-photo-16412582.jpeg'],
            ['kucing', 'Mimi', 'Ragdoll', 'betina', 12, 'Putih abu-abu', 'Mimi lembut dan mudah akrab setelah mengenal lingkungan baru. Sisir bulunya secara berkala.', true, false, 'https://images.pexels.com/photos/33585487/pexels-photo-33585487.jpeg'],
            ['kucing', 'Taro', 'Munchkin', 'jantan', 6, 'Cokelat putih', 'Taro aktif menjelajahi rumah dan senang bermain dengan mainan ringan. Ia membutuhkan ruang yang aman.', false, false, 'https://images.pexels.com/photos/30239303/pexels-photo-30239303.jpeg'],
            ['kucing', 'Kiki', 'Sphynx', 'betina', 20, 'Merah muda', 'Kiki ramah dan suka ditemani. Kulitnya perlu dijaga kebersihannya sesuai arahan dokter hewan.', true, true, 'https://images.pexels.com/photos/37667519/pexels-photo-37667519.jpeg'],
            ['kucing', 'Sasha', 'Maine Coon', 'betina', 26, 'Cokelat tabby', 'Sasha kalem dan suka mengamati lingkungan. Calon adopter perlu rutin menyisir bulunya yang lebat.', true, false, 'https://images.pexels.com/photos/11187356/pexels-photo-11187356.jpeg'],
            ['kucing', 'Oyen', 'Bengal', 'jantan', 11, 'Oranye belang', 'Oyen penuh rasa ingin tahu dan senang bermain. Sediakan aktivitas dan tempat bermain yang aman.', true, false, 'https://images.pexels.com/photos/11238585/pexels-photo-11238585.jpeg'],
            ['kucing', 'Loki', 'Anggora Mix', 'jantan', 14, 'Putih krem', 'Loki ramah dan terbiasa tinggal di dalam rumah. Informasi asal ras dapat dikonfirmasi saat bertemu.', false, false, 'https://images.pexels.com/photos/30002390/pexels-photo-30002390.jpeg'],
            ['anjing', 'Astra', 'Shiba Inu', 'betina', 17, 'Merah krem', 'Astra cerdas dan aktif berjalan-jalan. Ia membutuhkan latihan positif dan rutinitas harian.', true, true, 'https://images.pexels.com/photos/29101083/pexels-photo-29101083.jpeg'],
            ['anjing', 'Rex', 'German Shepherd', 'jantan', 28, 'Hitam cokelat', 'Rex tanggap dan setia kepada pengasuh yang dikenalnya. Ia cocok dengan keluarga yang siap beraktivitas.', true, false, 'https://images.pexels.com/photos/29582994/pexels-photo-29582994.jpeg'],
            ['anjing', 'Coco', 'Poodle', 'betina', 13, 'Krem', 'Coco mudah diajak berinteraksi dan senang belajar. Bulu keritingnya perlu perawatan teratur.', true, true, 'https://images.pexels.com/photos/34418146/pexels-photo-34418146.jpeg'],
            ['anjing', 'Bimo', 'Siberian Husky', 'jantan', 22, 'Putih abu-abu', 'Bimo ceria dan bertenaga. Ia memerlukan olahraga rutin serta lingkungan yang berpagar aman.', true, false, 'https://images.pexels.com/photos/38306667/pexels-photo-38306667.jpeg'],
            ['anjing', 'Toby', 'Dachshund', 'jantan', 10, 'Cokelat', 'Toby penasaran dan suka mengikuti pengasuhnya. Jaga aktivitasnya agar tetap sesuai kondisi tubuhnya.', false, false, 'https://images.pexels.com/photos/8093682/pexels-photo-8093682.jpeg'],
            ['anjing', 'Boni', 'Border Collie', 'betina', 19, 'Hitam putih', 'Boni cepat belajar dan menyukai permainan interaktif. Ia cocok untuk keluarga yang aktif.', true, true, 'https://images.pexels.com/photos/18184063/pexels-photo-18184063.jpeg'],
            ['anjing', 'Moka', 'French Bulldog', 'betina', 15, 'Cokelat muda', 'Moka penyayang dan senang beristirahat dekat keluarga. Perhatikan kebutuhan kesehatan dan kenyamanannya.', true, false, 'https://images.pexels.com/photos/18439085/pexels-photo-18439085.jpeg'],
            ['anjing', 'Maya', 'Labrador Retriever', 'betina', 24, 'Kuning', 'Maya ramah dan suka bermain lempar tangkap. Ia mencari keluarga yang dapat menemaninya berolahraga.', true, true, 'https://images.pexels.com/photos/39187573/pexels-photo-39187573.jpeg'],
            ['kelinci', 'Lola', 'Mini Rex', 'betina', 7, 'Abu-abu', 'Lola lembut dan nyaman berada di tempat yang tenang. Sediakan hay, air bersih, dan ruang bergerak.', true, false, 'https://images.pexels.com/photos/5703942/pexels-photo-5703942.jpeg'],
            ['kelinci', 'Snowy', 'Dutch', 'jantan', 9, 'Putih hitam', 'Snowy aktif menjelajahi area bermain. Ia perlu kandang luas dan interaksi harian yang lembut.', false, false, 'https://images.pexels.com/photos/38349010/pexels-photo-38349010.jpeg'],
            ['kelinci', 'Tofu', 'Lionhead', 'jantan', 5, 'Putih krem', 'Tofu suka mengunyah hay dan beristirahat di tempat teduh. Bulu di sekitar kepalanya perlu disisir.', true, false, 'https://images.pexels.com/photos/8654359/pexels-photo-8654359.jpeg'],
            ['kelinci', 'Pipi', 'Netherland Dwarf', 'betina', 8, 'Cokelat', 'Pipi bertubuh kecil dan pemalu saat awal bertemu. Beri waktu untuk beradaptasi dengan rumah baru.', false, false, 'https://images.pexels.com/photos/30197040/pexels-photo-30197040.jpeg'],
            ['burung', 'Rio', 'Cockatiel', 'jantan', 16, 'Abu-abu kuning', 'Rio aktif bersuara dan mulai terbiasa dengan manusia. Ia membutuhkan kandang bersih serta waktu berinteraksi.', false, false, 'https://images.pexels.com/photos/30174893/pexels-photo-30174893.jpeg'],
            ['burung', 'Blue', 'Budgerigar', 'betina', 10, 'Biru putih', 'Blue lincah dan senang bertengger. Letakkan kandangnya di area aman dengan sirkulasi udara yang baik.', false, false, 'https://images.pexels.com/photos/19822433/pexels-photo-19822433.jpeg'],
            ['burung', 'Sunny', 'Kenari', 'jantan', 18, 'Kuning', 'Sunny berkicau pada pagi hari dan menyukai suasana tenang. Jaga kebersihan kandang dan air minumnya.', false, false, 'https://images.pexels.com/photos/39505999/pexels-photo-39505999.jpeg'],
            ['hamster', 'Peanut', 'Roborovski', 'jantan', 3, 'Cokelat pasir', 'Peanut sangat lincah dan aktif pada malam hari. Gunakan kandang aman dengan roda dan alas yang sesuai.', false, false, 'https://images.pexels.com/photos/15373305/pexels-photo-15373305.jpeg'],
            ['hamster', 'Nori', 'Winter White', 'betina', 4, 'Abu-abu putih', 'Nori suka menggali alas kandang dan menyimpan makanan. Berikan tempat persembunyian yang nyaman.', false, false, 'https://images.pexels.com/photos/28749492/pexels-photo-28749492.jpeg'],
            ['hamster', 'Koko', 'Campbell', 'jantan', 5, 'Cokelat krem', 'Koko aktif menjelajahi kandangnya. Ia perlu lingkungan yang tenang dan penanganan yang hati-hati.', false, false, 'https://images.pexels.com/photos/3362697/pexels-photo-3362697.jpeg'],
            ['ikan', 'Biru', 'Cupang Halfmoon', 'jantan', 6, 'Biru merah', 'Ikan cupang ini dipelihara dalam wadah bersih dengan kualitas air yang terjaga. Pastikan kebutuhan airnya dipenuhi.', false, false, 'https://images.pexels.com/photos/2564496/pexels-photo-2564496.jpeg'],
            ['ikan', 'Guppy', 'Guppy Fancy', 'betina', 4, 'Warna-warni', 'Guppy aktif berenang dan cocok untuk akuarium yang sudah disiapkan dengan baik.', false, false, 'https://images.pexels.com/photos/12246532/pexels-photo-12246532.jpeg'],
            ['ikan', 'Koi', 'Koi Kohaku', 'jantan', 14, 'Putih merah', 'Koi memerlukan kolam dengan filtrasi yang sesuai dan kualitas air stabil. Pastikan kapasitas kolam mencukupi.', false, false, 'https://images.pexels.com/photos/34114524/pexels-photo-34114524.jpeg'],
            ['ikan', 'Goldie', 'Goldfish Oranda', 'betina', 8, 'Oranye putih', 'Goldie berenang aktif dan perlu akuarium berfilter dengan ruang yang cukup untuk tumbuh.', false, false, 'https://images.pexels.com/photos/12245114/pexels-photo-12245114.jpeg'],
        ];

        $hargaPerNama = [
            'Suki' => 1500000,
            'Kuro' => 3500000,
            'Mimi' => 4000000,
            'Taro' => 3500000,
            'Kiki' => 4500000,
            'Sasha' => 4500000,
            'Oyen' => 3500000,
            'Loki' => 700000,
            'Astra' => 3500000,
            'Rex' => 2500000,
            'Coco' => 2500000,
            'Bimo' => 3000000,
            'Toby' => 2500000,
            'Boni' => 3000000,
            'Moka' => 4000000,
            'Maya' => 2500000,
            'Lola' => 300000,
            'Snowy' => 200000,
            'Tofu' => 350000,
            'Pipi' => 300000,
            'Rio' => 1000000,
            'Blue' => 150000,
            'Sunny' => 300000,
            'Peanut' => 100000,
            'Nori' => 100000,
            'Koko' => 100000,
            'Biru' => 100000,
            'Guppy' => 25000,
            'Koi' => 500000,
            'Goldie' => 200000,
        ];

        foreach ($data as [$slug, $nama, $ras, $jenisKelamin, $umur, $warna, $deskripsi, $vaksin, $steril, $fotoUrl]) {
            $kategori = Kategori::where('slug', $slug)->first();
            if (! $kategori) {
                continue;
            }

            Hewan::updateOrCreate(
                ['nama' => $nama, 'kategori_id' => $kategori->id],
                [
                    'ras' => $ras,
                    'jenis_kelamin' => $jenisKelamin,
                    'umur_bulan' => $umur,
                    'warna' => $warna,
                    'deskripsi' => $deskripsi,
                    'kesehatan' => $vaksin ? 'Sehat, vaksin lengkap' : 'Sehat, belum divaksin',
                    'sudah_vaksin' => $vaksin,
                    'sudah_steril' => $steril,
                    'status' => 'tersedia',
                    'tipe_iklan' => Hewan::BERBAYAR,
                    'harga' => $hargaPerNama[$nama],
                    'kontak_wa' => '085785008669',
                    'foto_url' => $fotoUrl,
                ]
            );
        }
    }
}

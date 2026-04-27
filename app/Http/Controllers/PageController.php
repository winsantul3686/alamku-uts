<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    private function getAllDestinasiData(): array
    {
        return [
            ['nama'=>'Gunung Bromo','kategori'=>'Gunung','lokasi'=>'Jawa Timur','biaya'=>'Rp 29.000','rating'=>'4.9','deskripsi'=>'Gunung berapi aktif dengan lautan pasir dan pemandangan matahari terbit yang ikonik.','gambar'=>'https://images.unsplash.com/photo-1602154663343-89fe0bf541ab?q=80&w=1331&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'],
            ['nama'=>'Gunung Rinjani','kategori'=>'Gunung','lokasi'=>'Nusa Tenggara Barat','biaya'=>'Rp 150.000','rating'=>'4.9','deskripsi'=>'Gunung tertinggi kedua di Indonesia dengan danau kawah Segara Anak yang memukau.','gambar'=>'https://images.unsplash.com/photo-1698267703889-06c41f9acba5?q=80&w=1229&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'],
            ['nama'=>'Gunung Semeru','kategori'=>'Gunung','lokasi'=>'Jawa Timur','biaya'=>'Rp 35.000','rating'=>'4.8','deskripsi'=>'Puncak tertinggi di Pulau Jawa, dikenal dengan jalur pendakian yang menantang.','gambar'=>'https://images.unsplash.com/photo-1698444333435-421f0b85634b?q=80&w=697&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'],
            ['nama'=>'Gunung Kelimutu','kategori'=>'Gunung','lokasi'=>'Nusa Tenggara Timur','biaya'=>'Rp 20.000','rating'=>'4.8','deskripsi'=>'Memiliki tiga danau kawah dengan warna berbeda yang berubah secara misterius.','gambar'=>'https://plus.unsplash.com/premium_photo-1697729965168-239164236b54?q=80&w=1332&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'],
            ['nama'=>'Gunung Merapi','kategori'=>'Gunung','lokasi'=>'DI Yogyakarta','biaya'=>'Rp 25.000','rating'=>'4.7','deskripsi'=>'Gunung berapi paling aktif di Indonesia dengan pemandangan lereng yang menakjubkan.','gambar'=>'https://images.unsplash.com/photo-1518070588484-2b53926cba76?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'],
            ['nama'=>'Gunung Batur','kategori'=>'Gunung','lokasi'=>'Bali','biaya'=>'Rp 50.000','rating'=>'4.7','deskripsi'=>'Gunung berapi aktif dengan danau kaldera dan pemandangan matahari terbit terbaik di Bali.','gambar'=>'https://plus.unsplash.com/premium_photo-1694475533991-e448d4f3a0b0?q=80&w=1169&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'],
            ['nama'=>'Kawah Ijen','kategori'=>'Gunung','lokasi'=>'Jawa Timur','biaya'=>'Rp 100.000','rating'=>'4.8','deskripsi'=>'Kawah belerang dengan fenomena api biru (blue fire) yang hanya ada dua di dunia.','gambar'=>'https://plus.unsplash.com/premium_photo-1663013560294-9862ed4d1554?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'],

            ['nama'=>'Pantai Pink','kategori'=>'Pantai','lokasi'=>'Nusa Tenggara Timur','biaya'=>'Rp 20.000','rating'=>'4.7','deskripsi'=>'Pantai langka dengan pasir berwarna merah muda akibat campuran koral merah.','gambar'=>'https://images.unsplash.com/photo-1704948211410-007f7d5f4355?q=80&w=1332&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'],
            ['nama'=>'Pantai Kelingking','kategori'=>'Pantai','lokasi'=>'Bali','biaya'=>'Rp 10.000','rating'=>'4.9','deskripsi'=>'Dikenal sebagai T-Rex Bay, salah satu pemandangan pantai tersindah di Nusa Penida.','gambar'=>'https://awsimages.detik.net.id/community/media/visual/2023/06/10/objek-wisata-pantai-kelingking-di-desa-bunga-mekar-nusa-penida-beberapa-waktu-lalu-putu-kristadetikbali_169.jpeg?w=1200'],
            ['nama'=>'Pantai Tiga Warna','kategori'=>'Pantai','lokasi'=>'Jawa Timur','biaya'=>'Rp 10.000','rating'=>'4.6','deskripsi'=>'Pantai unik di Malang dengan gradasi warna air yang cantik — biru, hijau, dan putih.','gambar'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSEedtz8JWQt_kVXqLllAVG-385n7H9tw2p1A&s'],
            ['nama'=>'Pantai Ora','kategori'=>'Pantai','lokasi'=>'Maluku','biaya'=>'Rp 0','rating'=>'4.8','deskripsi'=>'Surga tersembunyi di Seram Utara dengan air biru jernih dan hutan mangrove.','gambar'=>'https://miro.medium.com/v2/1*rS51AvVdrsjm2CXB2jdgYQ.jpeg'],
            ['nama'=>'Gili Trawangan','kategori'=>'Pantai','lokasi'=>'Nusa Tenggara Barat','biaya'=>'Rp 15.000','rating'=>'4.7','deskripsi'=>'Pulau kecil dengan pantai berpasir putih, snorkeling, dan suasana bebas kendaraan.','gambar'=>'https://resort.co.id/wp-content/uploads/2025/02/Pulau-Gili-Trawangan-2.jpg'],
            ['nama'=>'Raja Ampat','kategori'=>'Pantai','lokasi'=>'Papua Barat','biaya'=>'Rp 500.000','rating'=>'5.0','deskripsi'=>'Surga bawah laut terbaik dunia dengan keanekaragaman hayati laut yang tak tertandingi.','gambar'=>'https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?auto=format&fit=crop&w=600&q=80'],
            ['nama'=>'Nusa Penida','kategori'=>'Pantai','lokasi'=>'Bali','biaya'=>'Rp 20.000','rating'=>'4.8','deskripsi'=>'Pulau dengan tebing dramatis, pantai tersembunyi, dan snorkeling bersama Manta Ray.','gambar'=>'https://nusapenida.org/wp-content/uploads/2023/09/Kelingking-Beach-Nusa-Penida-Bali-drone-panorama.jpg'],
            ['nama'=>'Kepulauan Derawan','kategori'=>'Pantai','lokasi'=>'Kalimantan Timur','biaya'=>'Rp 50.000','rating'=>'4.8','deskripsi'=>'Kepulauan tropis dengan penyu hijau, ubur-ubur tanpa sengatan, dan terumbu karang.','gambar'=>'https://thumb.viva.id/vivabali/1265x711/2025/10/13/68ec755a7dc54-kepulauan-derawan-kalimantan-timur_bali.jpg'],

            ['nama'=>'Air Terjun Tumpak Sewu','kategori'=>'Air Terjun','lokasi'=>'Jawa Timur','biaya'=>'Rp 15.000','rating'=>'4.9','deskripsi'=>'Dijuluki Niagara Indonesia, air terjun lebar spektakuler di lembah hijau.','gambar'=>'https://i0.wp.com/nusantaratrip.com/wp-content/uploads/2025/03/tumpak-sewu-lumajang-air-terjun.jpg?resize=981%2C551&ssl=1'],
            ['nama'=>'Air Terjun Sipiso-piso','kategori'=>'Air Terjun','lokasi'=>'Sumatera Utara','biaya'=>'Rp 10.000','rating'=>'4.6','deskripsi'=>'Air terjun setinggi 120 meter mengalir ke Danau Toba yang megah.','gambar'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcScugMi-KOSyRQ4C1DwEN5qVCLfDrnTakyJ0Q&s'],
            ['nama'=>'Curug Cikaso','kategori'=>'Air Terjun','lokasi'=>'Jawa Barat','biaya'=>'Rp 10.000','rating'=>'4.5','deskripsi'=>'Tiga air terjun kembar yang memukau di tengah hutan tropis Sukabumi.','gambar'=>'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/13/00/69/45/curug-cikaso.jpg?w=1200&h=-1&s=1'],
            ['nama'=>'Air Terjun Madakaripura','kategori'=>'Air Terjun','lokasi'=>'Jawa Timur','biaya'=>'Rp 15.000','rating'=>'4.7','deskripsi'=>'Air terjun tertinggi di Jawa berbentuk cekungan, tempat bertapa Gajah Mada.','gambar'=>'https://i0.wp.com/nusantaratrip.com/wp-content/uploads/2025/03/6-2926777924.webp?resize=1140%2C659&ssl=1'],
            ['nama'=>'Curug Bidadari','kategori'=>'Air Terjun','lokasi'=>'Jawa Barat','biaya'=>'Rp 20.000','rating'=>'4.4','deskripsi'=>'Air terjun cantik di Sentul Bogor dengan kolam alami berwarna biru toska.','gambar'=>'https://jejakpiknik.com/wp-content/uploads/2017/10/air-terjun-cantik.jpg'],

            ['nama'=>'Hutan Pinus Mangunan','kategori'=>'Hutan','lokasi'=>'DI Yogyakarta','biaya'=>'Rp 5.000','rating'=>'4.5','deskripsi'=>'Hutan pinus dengan jalur treking estetik dan spot foto instagramable.','gambar'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSIje4K0CAs2HP0ykE4BGz5-pgpemRWa6AsQg&s'],
            ['nama'=>'Taman Nasional Baluran','kategori'=>'Hutan','lokasi'=>'Jawa Timur','biaya'=>'Rp 15.000','rating'=>'4.7','deskripsi'=>'Dijuluki Africa van Java, savana luas dengan banteng dan kerbau liar.','gambar'=>'https://www.yukbanyuwangi.co.id/wp-content/uploads/2025/03/taman-nasional-baluran.jpg'],
            ['nama'=>'Kepulauan Komodo','kategori'=>'Hutan','lokasi'=>'Nusa Tenggara Timur','biaya'=>'Rp 225.000','rating'=>'4.9','deskripsi'=>'Rumah asli Komodo — kadal terbesar di dunia — dengan pantai Pink dan diving kelas dunia.','gambar'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTSK9lWBDEeBAlcm7XQJAyUKDeKa5z3f1MVyA&s'],
            ['nama'=>'Danau Toba','kategori'=>'Danau','lokasi'=>'Sumatera Utara','biaya'=>'Rp 10.000','rating'=>'4.8','deskripsi'=>'Danau vulkanik terbesar di dunia dengan Pulau Samosir di tengahnya.','gambar'=>'https://img.freepik.com/premium-photo/serene-lake-nestled-amidst-verdant-hills-small-island-distance_186666-24714.jpg?semt=ais_hybrid&w=740&q=80'],
            ['nama'=>'Danau Kelimutu','kategori'=>'Danau','lokasi'=>'Nusa Tenggara Timur','biaya'=>'Rp 20.000','rating'=>'4.8','deskripsi'=>'Tiga danau berwarna unik di puncak gunung berapi yang berubah warna secara misterius.','gambar'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSvy97vRbqNYKmpbcKGreQU-JdrqSI8V_8l0g&s'],
            ['nama'=>'Pulau Komodo','kategori'=>'Hutan','lokasi'=>'Nusa Tenggara Timur','biaya'=>'Rp 225.000','rating'=>'4.9','deskripsi'=>'Taman Nasional UNESCO, habitat Komodo dengan lanskap savana dan pantai eksotis.','gambar'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSVWjFyuT5cOtak7td1IPgr4ANTRBxWhZ9bCg&s'],
        ];
    }

    public function login()
    {
        return view('halaman.login');
    }

    public function prosesLogin(Request $request)
    {
        $username = $request->input('username');
        if (!$username) {
            return redirect()->route('login');
        }
        session(['username' => $username]);
        return redirect()->route('dashboard');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }

    public function dashboard()
    {
        if (!session('username')) return redirect()->route('login');

        $username = session('username');
        $semua    = $this->getAllDestinasiData();

        usort($semua, fn($a, $b) => $b['rating'] <=> $a['rating']);
        $destinasiUnggulan = array_slice($semua, 0, 6);

        $totalDestinasi = count($semua);
        $totalProvinsi  = count(array_unique(array_column($semua, 'lokasi')));
        $totalKategori  = count(array_unique(array_column($semua, 'kategori')));

        return view('halaman.dashboard', compact('username','destinasiUnggulan','totalDestinasi','totalProvinsi','totalKategori'));
    }

    public function pengelolaan(Request $request)
    {
        if (!session('username')) return redirect()->route('login');

        $destinasi = $this->getAllDestinasiData();
        $search    = $request->input('search', '');
        $kategori  = $request->input('kategori', 'Semua');

        if ($search) {
            $destinasi = array_filter($destinasi, function ($item) use ($search) {
                return stripos($item['nama'], $search) !== false
                    || stripos($item['lokasi'], $search) !== false
                    || stripos($item['kategori'], $search) !== false
                    || stripos($item['deskripsi'], $search) !== false;
            });
        }

        if ($kategori && $kategori !== 'Semua') {
            $destinasi = array_filter($destinasi, fn($item) => $item['kategori'] === $kategori);
        }

        $destinasi = array_values($destinasi);

        return view('halaman.pengelolaan', compact('destinasi','search','kategori'));
    }

    public function profile()
    {
        if (!session('username')) return redirect()->route('login');

        $username = session('username');
        $allData  = $this->getAllDestinasiData();

        $stats = [
            ['label'=>'Total Destinasi','nilai'=>count($allData)],
            ['label'=>'Provinsi','nilai'=>count(array_unique(array_column($allData,'lokasi')))],
            ['label'=>'Kategori Wisata','nilai'=>count(array_unique(array_column($allData,'kategori')))],
        ];

        return view('halaman.profile', compact('username','stats'));
    }
}

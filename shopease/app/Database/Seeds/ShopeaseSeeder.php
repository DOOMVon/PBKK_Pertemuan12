<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ShopeaseSeeder extends Seeder
{
    public function run(): void
    {
        $sekarang = date('Y-m-d H:i:s');
        $sandi    = password_hash('rahasia123', PASSWORD_BCRYPT);

        $this->db->table('users')->insertBatch([
            ['id' => 1, 'name' => 'Malvin Jonathan', 'email' => 'admin@shopease.example', 'password' => $sandi, 'role' => 'admin', 'phone' => '081200000001', 'address' => 'Jalan Teknik Kimia Nomor 12, Keputih, Sukolilo, Surabaya', 'created_at' => $sekarang],
            ['id' => 2, 'name' => 'Sita Rahmawati', 'email' => 'operator@shopease.example', 'password' => $sandi, 'role' => 'operator', 'phone' => '081200000002', 'address' => 'Jalan Arief Rahman Hakim Nomor 45, Klampis Ngasem, Surabaya', 'created_at' => $sekarang],
            ['id' => 3, 'name' => 'Bagas Pranata', 'email' => 'bagas@shopease.example', 'password' => $sandi, 'role' => 'customer', 'phone' => '081200000003', 'address' => 'Jalan Manyar Kertoarjo Nomor 8, Mojo, Gubeng, Surabaya', 'created_at' => $sekarang],
            ['id' => 4, 'name' => 'Nadia Pratiwi', 'email' => 'nadia@shopease.example', 'password' => $sandi, 'role' => 'customer', 'phone' => '081200000004', 'address' => 'Jalan Dharmahusada Indah Nomor 21, Mulyorejo, Surabaya', 'created_at' => $sekarang],
        ]);


        $this->db->table('categories')->insertBatch([
            ['id' => 1, 'name' => 'Elektronik', 'description' => 'Perangkat kerja dan aksesori komputer.', 'created_at' => $sekarang],
            ['id' => 2, 'name' => 'Perlengkapan Rumah', 'description' => 'Furnitur ringan dan perlengkapan ruang kerja di rumah.', 'created_at' => $sekarang],
            ['id' => 3, 'name' => 'Fashion', 'description' => 'Pakaian dan tas untuk kegiatan harian.', 'created_at' => $sekarang],
            ['id' => 4, 'name' => 'Olahraga', 'description' => 'Perlengkapan latihan di rumah maupun di luar ruangan.', 'created_at' => $sekarang],
        ]);

        $petaKategori = ['Elektronik' => 1, 'Perlengkapan Rumah' => 2, 'Fashion' => 3, 'Olahraga' => 4];

        $produk = [
            ['Keyboard Mekanik 68 Tombol', 'Elektronik', 485000, 24, 'unit', 'Sakelar linear dengan rangka aluminium dan sambungan nirkabel 2,4 GHz. Daya tahan baterai mencapai empat puluh jam pemakaian.'],
            ['Mouse Nirkabel Senyap', 'Elektronik', 165000, 40, 'unit', 'Sensor 4000 DPI dengan tombol klik senyap. Cocok untuk ruang kerja bersama dan perpustakaan.'],
            ['Monitor 24 Inci IPS', 'Elektronik', 1750000, 12, 'unit', 'Resolusi 1920 kali 1080 piksel dengan laju penyegaran 75 Hz dan dudukan yang dapat diatur ketinggiannya.'],
            ['Hub USB C Tujuh Port', 'Elektronik', 295000, 30, 'unit', 'Menyediakan HDMI, dua USB 3.0, pembaca kartu SD, dan pengisian daya tembus 100 watt.'],
            ['Lampu Meja LED', 'Perlengkapan Rumah', 189000, 35, 'unit', 'Tiga tingkat kehangatan cahaya dengan lengan yang dapat dilipat dan pengatur kecerahan sentuh.'],
            ['Rak Buku Tiga Tingkat', 'Perlengkapan Rumah', 420000, 18, 'unit', 'Kayu olahan dengan lapisan antigores. Beban maksimum dua belas kilogram per tingkat.'],
            ['Kursi Kerja Ergonomis', 'Perlengkapan Rumah', 1250000, 9, 'unit', 'Sandaran jaring dengan penopang pinggang yang dapat diatur dan alas duduk busa cetak.'],
            ['Kotak Penyimpanan Lipat', 'Perlengkapan Rumah', 75000, 60, 'buah', 'Kain tebal berlapis dengan rangka kawat. Dapat dilipat rata ketika tidak dipakai.'],
            ['Kaos Katun Combed 30s', 'Fashion', 95000, 80, 'potong', 'Bahan katun combed dengan jahitan rantai pada bagian bahu. Tersedia potongan reguler.'],
            ['Jaket Parasut Antiair', 'Fashion', 275000, 26, 'potong', 'Lapisan luar antiair dengan ventilasi punggung dan saku dalam berkancing.'],
            ['Tas Ransel 25 Liter', 'Fashion', 320000, 22, 'unit', 'Sekat laptop empat belas inci berlapis busa dan tali bahu dengan bantalan udara.'],
            ['Matras Yoga 6 Milimeter', 'Olahraga', 155000, 33, 'unit', 'Permukaan bertekstur antiselip dengan tali jinjing. Panjang 183 sentimeter.'],
            ['Dumbel Lapis Karet 5 Kg', 'Olahraga', 210000, 20, 'pasang', 'Besi cor berlapis karet dengan pegangan bergerigi. Dijual sepasang.'],
            ['Botol Minum Vakum 750 ml', 'Olahraga', 135000, 48, 'unit', 'Baja antikarat dua lapis yang menjaga suhu dingin selama dua belas jam.'],
            ['Tali Lompat Berbantalan', 'Olahraga', 68000, 55, 'unit', 'Panjang tali dapat disetel dengan pegangan berbantalan dan bantalan putar.'],
            ['Power Bank 20000 mAh', 'Elektronik', 345000, 28, 'unit', 'Dua keluaran USB dan satu USB C dengan pengisian cepat 22,5 watt serta layar sisa daya.'],
        ];

        $baris = [];
        foreach ($produk as $p) {
            $baris[] = [
                'name'        => $p[0],
                'category'    => $p[1],
                'category_id' => $petaKategori[$p[1]],
                'price'       => $p[2],
                'stock'       => $p[3],
                'unit'        => $p[4],
                'description' => $p[5],
                'is_active'   => 1,
                'created_at'  => $sekarang,
            ];
        }

        $this->db->table('products')->insertBatch($baris);
    }
}

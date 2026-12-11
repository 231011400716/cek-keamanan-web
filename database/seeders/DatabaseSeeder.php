<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Tagihan;
use App\Models\Keuangan;
use App\Models\Pengumuman;
use App\Models\Pengaturan;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Pengaturan::create([
            'nama_kos'          => 'Kosan Piko',
            'grace_period_hari' => 3,
            'denda_per_hari'    => 10000,
            'info_rekening'     => 'BCA 7120458910 a.n. Piko (Pemilik Kos)',
        ]);

        User::create([
            'name'     => 'Piko (Pemilik)',
            'email'    => 'pemilik@kos.com',
            'no_wa'    => '081234567890',
            'role'     => 'pemilik',
            'password' => Hash::make('password123'),
        ]);

        $kamarA1 = Kamar::create([
            'nomor_kamar'   => 'A-01',
            'tipe_kamar'    => 'AC + Kamar Mandi Dalam',
            'harga_bulanan' => 1200000,
            'fasilitas'     => 'Kasur Queen, Lemari, AC, WiFi, Kamar Mandi Dalam',
            'status'        => 'terisi',
        ]);

        $kamarA2 = Kamar::create([
            'nomor_kamar'   => 'A-02',
            'tipe_kamar'    => 'AC + Kamar Mandi Dalam',
            'harga_bulanan' => 1200000,
            'fasilitas'     => 'Kasur Queen, Lemari, AC, WiFi, Kamar Mandi Dalam',
            'status'        => 'terisi',
        ]);

        Kamar::create([
            'nomor_kamar'   => 'B-01',
            'tipe_kamar'    => 'Standard Kipas Angin',
            'harga_bulanan' => 750000,
            'fasilitas'     => 'Kasur Single, Lemari, Kipas Angin, WiFi',
            'status'        => 'tersedia',
        ]);

        Kamar::create([
            'nomor_kamar'   => 'B-02',
            'tipe_kamar'    => 'Standard Kipas Angin',
            'harga_bulanan' => 750000,
            'fasilitas'     => 'Kasur Single, Lemari, Kipas Angin, WiFi',
            'status'        => 'tersedia',
        ]);

        // Penghuni 1 (Menunggak 5 hari -> melewati grace period 3 hari, kena denda 2 hari)
        $user1 = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@kos.com',
            'no_wa'    => '081299887766',
            'role'     => 'penghuni',
            'password' => Hash::make('password123'),
        ]);

        $jatuhTempo1 = Carbon::now('Asia/Jakarta')->subDays(5);
        $penghuni1 = Penghuni::create([
            'user_id'             => $user1->id,
            'kamar_id'            => $kamarA1->id,
            'nik'                 => '3674011505010001',
            'kontak_darurat'      => '081311223344 (Ibu Budi)',
            'tanggal_masuk'       => $jatuhTempo1->copy()->subMonth()->toDateString(),
            'tanggal_jatuh_tempo' => $jatuhTempo1->day,
            'aktif_sampai'        => $jatuhTempo1->toDateString(),
            'uang_deposit'        => 500000,
            'status_huni'         => 'aktif',
        ]);

        Tagihan::create([
            'kode_tagihan'  => 'INV-' . date('Ym') . '-001',
            'penghuni_id'   => $penghuni1->id,
            'kamar_id'      => $kamarA1->id,
            'periode_bulan' => $jatuhTempo1->translatedFormat('F Y'),
            'jatuh_tempo'   => $jatuhTempo1->toDateString(),
            'nominal_sewa'  => $kamarA1->harga_bulanan,
            'nominal_denda' => 0,
            'total_bayar'   => $kamarA1->harga_bulanan,
            'status'        => 'belum_bayar',
        ]);

        // Penghuni 2 (Mendekati jatuh tempo H-2)
        $user2 = User::create([
            'name'     => 'Siti Aminah',
            'email'    => 'siti@kos.com',
            'no_wa'    => '085712345678',
            'role'     => 'penghuni',
            'password' => Hash::make('password123'),
        ]);

        $jatuhTempo2 = Carbon::now('Asia/Jakarta')->addDays(2);
        $penghuni2 = Penghuni::create([
            'user_id'             => $user2->id,
            'kamar_id'            => $kamarA2->id,
            'nik'                 => '3674012408020002',
            'kontak_darurat'      => '081255667788 (Ayah Siti)',
            'tanggal_masuk'       => $jatuhTempo2->copy()->subMonth()->toDateString(),
            'tanggal_jatuh_tempo' => $jatuhTempo2->day,
            'aktif_sampai'        => $jatuhTempo2->toDateString(),
            'uang_deposit'        => 500000,
            'status_huni'         => 'aktif',
        ]);

        Tagihan::create([
            'kode_tagihan'  => 'INV-' . date('Ym') . '-002',
            'penghuni_id'   => $penghuni2->id,
            'kamar_id'      => $kamarA2->id,
            'periode_bulan' => $jatuhTempo2->translatedFormat('F Y'),
            'jatuh_tempo'   => $jatuhTempo2->toDateString(),
            'nominal_sewa'  => $kamarA2->harga_bulanan,
            'nominal_denda' => 0,
            'total_bayar'   => $kamarA2->harga_bulanan,
            'status'        => 'belum_bayar',
        ]);

        Keuangan::create([
            'tanggal'    => Carbon::now('Asia/Jakarta')->subDays(10)->toDateString(),
            'jenis'      => 'pemasukan',
            'kategori'   => 'Sewa Kamar',
            'nominal'    => 2400000,
            'keterangan' => 'Pembayaran sewa awal Kamar A-01 & A-02',
            'referensi'  => 'INIT-01',
        ]);

        Keuangan::create([
            'tanggal'    => Carbon::now('Asia/Jakarta')->subDays(4)->toDateString(),
            'jenis'      => 'pengeluaran',
            'kategori'   => 'Listrik & WiFi Kos',
            'nominal'    => 450000,
            'keterangan' => 'Tagihan WiFi Biznet & Listrik Area Umum',
            'referensi'  => 'OPS-01',
        ]);

        Pengumuman::create([
            'judul'    => 'Jadwal Pembersihan Toren Air & Pengecekan AC',
            'isi'      => 'Diberitahukan kepada seluruh penghuni bahwa hari Minggu pukul 09.00 WIB akan dilakukan pengurasan toren air. Mohon menampung air secukupnya.',
            'is_aktif' => true,
        ]);
    }
}
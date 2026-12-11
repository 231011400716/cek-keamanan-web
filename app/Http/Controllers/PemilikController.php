<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Tagihan;
use App\Models\Keluhan;
use App\Models\Keuangan;
use App\Models\Pengumuman;
use App\Models\Pengaturan;

class PemilikController extends Controller
{
    /**
     * Engine Otomatis: Menghitung denda keterlambatan real-time berdasarkan grace period
     */
    private function sinkronDendaOtomatis()
    {
        $pengaturan = Pengaturan::first();
        if (!$pengaturan) return;

        $hariIni = Carbon::now('Asia/Jakarta')->startOfDay();
        $tagihans = Tagihan::whereIn('status', ['belum_bayar', 'menunggu_verifikasi'])->get();

        foreach ($tagihans as $tagihan) {
            $jatuhTempo = Carbon::parse($tagihan->jatuh_tempo, 'Asia/Jakarta')->startOfDay();
            $batasTenggang = $jatuhTempo->copy()->addDays($pengaturan->grace_period_hari);

            if ($hariIni->gt($batasTenggang)) {
                $hariTelatKenaDenda = (int) $batasTenggang->diffInDays($hariIni);
                $dendaBaru = $hariTelatKenaDenda * $pengaturan->denda_per_hari;
            } else {
                $dendaBaru = 0;
            }

            if ((int) $tagihan->nominal_denda !== (int) $dendaBaru) {
                $tagihan->update([
                    'nominal_denda' => $dendaBaru,
                    'total_bayar'   => $tagihan->nominal_sewa + $dendaBaru,
                ]);
            }
        }
    }

    /**
     * Helper Gratis Tanpa API: Format nomor 08xxx ke 628xxx & buat link wa.me otomatis
     */
    private function buatLinkWa($noWa, $pesan)
    {
        $nomor = preg_replace('/[^0-9]/', '', $noWa ?? '');
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }
        return "https://wa.me/{$nomor}?text=" . urlencode($pesan);
    }

    // ================= DASHBOARD, GRAFIK ANALITIK & KALENDER VISUAL =================
    public function dashboard(Request $request)
    {
        $this->sinkronDendaOtomatis();

        $totalKamar     = Kamar::count();
        $kamarTerisi    = Kamar::where('status', 'terisi')->count();
        $kamarTersedia  = Kamar::where('status', 'tersedia')->count();
        $kamarPerbaikan = Kamar::where('status', 'perbaikan')->count();

        $bulanIni = Carbon::now('Asia/Jakarta')->month;
        $tahunIni = Carbon::now('Asia/Jakarta')->year;

        $pemasukanBulanIni = Keuangan::where('jenis', 'pemasukan')
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('nominal');

        $pengeluaranBulanIni = Keuangan::where('jenis', 'pengeluaran')
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('nominal');

        $labaBersih = $pemasukanBulanIni - $pengeluaranBulanIni;

        $keluhanAktif = Keluhan::whereIn('status', ['menunggu', 'diproses'])->count();
        $tagihanMenungguVerifikasi = Tagihan::where('status', 'menunggu_verifikasi')->count();

        // Data Grafik Keuangan 6 Bulan Terakhir
        $chartLabels = [];
        $chartPemasukan = [];
        $chartPengeluaran = [];

        for ($i = 5; $i >= 0; $i--) {
            $waktu = Carbon::now('Asia/Jakarta')->subMonths($i);
            $chartLabels[] = $waktu->translatedFormat('M Y');

            $chartPemasukan[] = (int) Keuangan::where('jenis', 'pemasukan')
                ->whereMonth('tanggal', $waktu->month)
                ->whereYear('tanggal', $waktu->year)
                ->sum('nominal');

            $chartPengeluaran[] = (int) Keuangan::where('jenis', 'pengeluaran')
                ->whereMonth('tanggal', $waktu->month)
                ->whereYear('tanggal', $waktu->year)
                ->sum('nominal');
        }

        // Kalender Visual Jatuh Tempo (Bulan dipilih atau bulan berjalan)
        $bulanKalender = (int) $request->get('bulan', $bulanIni);
        $tahunKalender = (int) $request->get('tahun', $tahunIni);
        $tanggalAwal   = Carbon::createFromDate($tahunKalender, $bulanKalender, 1, 'Asia/Jakarta');
        $jumlahHari    = $tanggalAwal->daysInMonth;
        $hariPertama   = $tanggalAwal->dayOfWeek;

        $hariIni = Carbon::now('Asia/Jakarta')->startOfDay();
        $penghuniAktif = Penghuni::with(['user', 'kamar', 'tagihans'])->where('status_huni', 'aktif')->get();
        $pengaturan = Pengaturan::first();
        $namaKos = $pengaturan->nama_kos ?? 'Kosan Piko';
        $infoRekening = $pengaturan->info_rekening ?? '-';

        $eventsKalender = [];
        $jatuhTempoHariIni = [];

        foreach ($penghuniAktif as $p) {
            $tgl = min($p->tanggal_jatuh_tempo, $jumlahHari);
            $tanggalEvent = Carbon::createFromDate($tahunKalender, $bulanKalender, $tgl, 'Asia/Jakarta')->startOfDay();

            $tagihanBulan = $p->tagihans->first(function ($t) use ($tahunKalender, $bulanKalender) {
                $jt = Carbon::parse($t->jatuh_tempo);
                return $jt->year === $tahunKalender && $jt->month === $bulanKalender;
            });

            if ($tagihanBulan && $tagihanBulan->status === 'lunas') {
                $warna = 'success';
                $statusLabel = 'Lunas';
            } elseif ($tanggalEvent->lt($hariIni)) {
                $warna = 'danger';
                $statusLabel = 'Menunggak';
            } elseif ($hariIni->diffInDays($tanggalEvent, false) <= 3) {
                $warna = 'warning';
                $statusLabel = 'Segera Jatuh Tempo';
            } else {
                $warna = 'primary';
                $statusLabel = 'Terjadwal';
            }

            $eventsKalender[$tgl][] = [
                'nama'   => $p->user->name,
                'kamar'  => $p->kamar->nomor_kamar,
                'warna'  => $warna,
                'status' => $statusLabel,
                'denda'  => $tagihanBulan ? $tagihanBulan->nominal_denda : 0,
            ];

            // Deteksi otomatis penghuni yang jatuh tempo HARI INI dan belum lunas
            if ($p->tanggal_jatuh_tempo == $hariIni->day && (!$tagihanBulan || $tagihanBulan->status !== 'lunas')) {
                $nominalTagihan = $tagihanBulan ? $tagihanBulan->total_bayar : $p->kamar->harga_bulanan;
                $pesanWa = "Halo *{$p->user->name}*,\n\n"
                    . "Pengingat pembayaran sewa *{$namaKos}* untuk *Kamar {$p->kamar->nomor_kamar}* jatuh tempo hari ini (" . $hariIni->translatedFormat('d F Y') . ").\n"
                    . "Total tagihan: *Rp " . number_format($nominalTagihan, 0, ',', '.') . "*\n"
                    . "Rekening tujuan: {$infoRekening}\n\n"
                    . "Mohon segera melakukan pembayaran dan mengunggah bukti bayar melalui portal penghuni. Terima kasih!";

                $jatuhTempoHariIni[] = [
                    'nama'    => $p->user->name,
                    'kamar'   => $p->kamar->nomor_kamar,
                    'no_wa'   => $p->user->no_wa,
                    'nominal' => $nominalTagihan,
                    'link_wa' => $this->buatLinkWa($p->user->no_wa, $pesanWa),
                ];
            }
        }

        $tagihanTerbaru = Tagihan::with(['penghuni.user', 'kamar'])
            ->where('status', '!=', 'lunas')
            ->orderBy('jatuh_tempo', 'asc')
            ->get();

        return view('pemilik.dashboard', compact(
            'totalKamar', 'kamarTerisi', 'kamarTersedia', 'kamarPerbaikan',
            'pemasukanBulanIni', 'pengeluaranBulanIni', 'labaBersih',
            'keluhanAktif', 'tagihanMenungguVerifikasi',
            'chartLabels', 'chartPemasukan', 'chartPengeluaran',
            'tanggalAwal', 'jumlahHari', 'hariPertama', 'eventsKalender',
            'tagihanTerbaru', 'jatuhTempoHariIni'
        ));
    }

    // ================= MANAJEMEN KAMAR =================
    public function kamarIndex()
    {
        $kamars = Kamar::with('penghuniAktif.user')->orderBy('nomor_kamar')->get();
        return view('pemilik.kamar', compact('kamars'));
    }

    public function kamarStore(Request $request)
    {
        $request->validate([
            'nomor_kamar'   => 'required|unique:kamars,nomor_kamar',
            'tipe_kamar'    => 'required',
            'harga_bulanan' => 'required|numeric|min:0',
            'fasilitas'     => 'nullable',
        ]);

        Kamar::create($request->only('nomor_kamar', 'tipe_kamar', 'harga_bulanan', 'fasilitas'));
        return back()->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function kamarUpdate(Request $request, Kamar $kamar)
    {
        $request->validate([
            'nomor_kamar'   => 'required|unique:kamars,nomor_kamar,' . $kamar->id,
            'tipe_kamar'    => 'required',
            'harga_bulanan' => 'required|numeric|min:0',
            'fasilitas'     => 'nullable',
            'status'        => 'required|in:tersedia,terisi,perbaikan',
        ]);

        $kamar->update($request->only('nomor_kamar', 'tipe_kamar', 'harga_bulanan', 'fasilitas', 'status'));
        return back()->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function kamarDestroy(Kamar $kamar)
    {
        if ($kamar->status === 'terisi') {
            return back()->with('error', 'Kamar sedang terisi penghuni, tidak dapat dihapus.');
        }
        $kamar->delete();
        return back()->with('success', 'Kamar berhasil dihapus.');
    }

    // ================= MANAJEMEN PENGHUNI (CHECK-IN / CHECK-OUT) =================
    public function penghuniIndex()
    {
        $penghunis = Penghuni::with(['user', 'kamar'])
            ->orderByRaw("FIELD(status_huni, 'aktif', 'checkout')")
            ->latest()
            ->get();
        $kamarTersedia = Kamar::where('status', 'tersedia')->orderBy('nomor_kamar')->get();

        return view('pemilik.penghuni', compact('penghunis', 'kamarTersedia'));
    }

    public function penghuniStore(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:100',
            'email'             => 'required|email|unique:users,email',
            'no_wa'             => 'required|string|max:20',
            'password'          => 'required|min:6',
            'kamar_id'          => 'required|exists:kamars,id',
            'nik'               => 'nullable|string|max:20',
            'kontak_darurat'    => 'nullable|string|max:50',
            'tanggal_masuk'     => 'required|date',
            'uang_deposit'      => 'nullable|numeric|min:0',
            'status_bayar_awal' => 'required|in:lunas,belum_bayar',
        ]);

        DB::transaction(function () use ($request) {
            $kamar = Kamar::findOrFail($request->kamar_id);
            $tglMasuk = Carbon::parse($request->tanggal_masuk, 'Asia/Jakarta');
            $jatuhTempoBerikutnya = $tglMasuk->copy()->addMonth();

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'no_wa'    => $request->no_wa,
                'role'     => 'penghuni',
                'password' => Hash::make($request->password),
            ]);

            $penghuni = Penghuni::create([
                'user_id'             => $user->id,
                'kamar_id'            => $kamar->id,
                'nik'                 => $request->nik,
                'kontak_darurat'      => $request->kontak_darurat,
                'tanggal_masuk'       => $tglMasuk->toDateString(),
                'tanggal_jatuh_tempo' => $tglMasuk->day,
                'aktif_sampai'        => $jatuhTempoBerikutnya->toDateString(),
                'uang_deposit'        => $request->uang_deposit ?? 0,
                'status_huni'         => 'aktif',
            ]);

            $kamar->update(['status' => 'terisi']);

            $kodeTagihan = 'INV-' . date('Ymd') . '-' . rand(100, 999);
            $isLunas = $request->status_bayar_awal === 'lunas';

            Tagihan::create([
                'kode_tagihan'  => $kodeTagihan,
                'penghuni_id'   => $penghuni->id,
                'kamar_id'      => $kamar->id,
                'periode_bulan' => $tglMasuk->translatedFormat('F Y'),
                'jatuh_tempo'   => $tglMasuk->toDateString(),
                'nominal_sewa'  => $kamar->harga_bulanan,
                'nominal_denda' => 0,
                'total_bayar'   => $kamar->harga_bulanan,
                'status'        => $isLunas ? 'lunas' : 'belum_bayar',
                'tanggal_bayar' => $isLunas ? now() : null,
            ]);

            if ($isLunas) {
                Keuangan::create([
                    'tanggal'    => now()->toDateString(),
                    'jenis'      => 'pemasukan',
                    'kategori'   => 'Sewa Kamar',
                    'nominal'    => $kamar->harga_bulanan,
                    'keterangan' => "Sewa awal kamar {$kamar->nomor_kamar} - {$user->name}",
                    'referensi'  => $kodeTagihan,
                ]);
            }
        });

        return back()->with('success', 'Check-in penghuni baru berhasil diproses!');
    }

    public function penghuniCheckout(Penghuni $penghuni)
    {
        DB::transaction(function () use ($penghuni) {
            $penghuni->update([
                'status_huni'      => 'checkout',
                'tanggal_checkout' => now()->toDateString(),
            ]);

            $penghuni->kamar->update(['status' => 'tersedia']);
        });

        return back()->with('success', "Penghuni {$penghuni->user->name} telah check-out. Kamar {$penghuni->kamar->nomor_kamar} kini tersedia kembali.");
    }

    // ================= MANAJEMEN TAGIHAN & DENDA =================
    public function tagihanIndex()
    {
        $this->sinkronDendaOtomatis();
        $tagihans = Tagihan::with(['penghuni.user', 'kamar'])
            ->orderByRaw("FIELD(status, 'menunggu_verifikasi', 'belum_bayar', 'lunas')")
            ->orderBy('jatuh_tempo', 'asc')
            ->get();

        return view('pemilik.tagihan', compact('tagihans'));
    }

    public function tagihanGenerateBulanan()
    {
        $penghuniAktif = Penghuni::with(['kamar', 'user'])->where('status_huni', 'aktif')->get();
        $jumlahDibuat = 0;

        foreach ($penghuniAktif as $p) {
            $jatuhTempoBerikutnya = Carbon::parse($p->aktif_sampai, 'Asia/Jakarta');
            if (Carbon::now('Asia/Jakarta')->addDays(7)->gte($jatuhTempoBerikutnya)) {
                $periode = $jatuhTempoBerikutnya->translatedFormat('F Y');
                $sudahAda = Tagihan::where('penghuni_id', $p->id)
                    ->where('jatuh_tempo', $jatuhTempoBerikutnya->toDateString())
                    ->exists();

                if (!$sudahAda) {
                    Tagihan::create([
                        'kode_tagihan'  => 'INV-' . date('Ymd') . '-' . rand(100, 999),
                        'penghuni_id'   => $p->id,
                        'kamar_id'      => $p->kamar_id,
                        'periode_bulan' => $periode,
                        'jatuh_tempo'   => $jatuhTempoBerikutnya->toDateString(),
                        'nominal_sewa'  => $p->kamar->harga_bulanan,
                        'nominal_denda' => 0,
                        'total_bayar'   => $p->kamar->harga_bulanan,
                        'status'        => 'belum_bayar',
                    ]);
                    $jumlahDibuat++;
                }
            }
        }

        return back()->with('success', "Berhasil membuat {$jumlahDibuat} tagihan baru untuk penghuni yang mendekati jatuh tempo.");
    }

    public function tagihanVerifikasi(Tagihan $tagihan)
    {
        if ($tagihan->status === 'lunas') {
            return back()->with('error', 'Tagihan ini sudah berstatus lunas.');
        }

        $this->sinkronDendaOtomatis();
        $tagihan->refresh();

        DB::transaction(function () use ($tagihan) {
            $tagihan->update([
                'status'        => 'lunas',
                'tanggal_bayar' => now(),
            ]);

            $penghuni = $tagihan->penghuni;
            $aktifBaru = Carbon::parse($tagihan->jatuh_tempo)->addMonth()->toDateString();
            $penghuni->update(['aktif_sampai' => $aktifBaru]);

            Keuangan::create([
                'tanggal'    => now()->toDateString(),
                'jenis'      => 'pemasukan',
                'kategori'   => $tagihan->nominal_denda > 0 ? 'Sewa Kamar + Denda' : 'Sewa Kamar',
                'nominal'    => $tagihan->total_bayar,
                'keterangan' => "Pelunasan {$tagihan->kode_tagihan} - {$penghuni->user->name} (Kamar {$tagihan->kamar->nomor_kamar})",
                'referensi'  => $tagihan->kode_tagihan,
            ]);
        });

        return back()->with('success', "Tagihan {$tagihan->kode_tagihan} diverifikasi lunas & otomatis masuk ke Buku Kas!");
    }

    public function tagihanKirimPengingatWa(Tagihan $tagihan)
    {
        $this->sinkronDendaOtomatis();
        $tagihan->refresh();

        $pengaturan = Pengaturan::first();
        $namaKos = $pengaturan->nama_kos ?? 'Kosan Piko';
        $infoRekening = $pengaturan->info_rekening ?? '-';

        $pesan = "Halo *{$tagihan->penghuni->user->name}*,\n\n"
            . "Pengingat tagihan sewa *{$namaKos}* untuk *Kamar {$tagihan->kamar->nomor_kamar}* periode *{$tagihan->periode_bulan}* jatuh tempo pada *" . Carbon::parse($tagihan->jatuh_tempo)->format('d/m/Y') . "*.\n"
            . "Total tagihan: *Rp " . number_format($tagihan->total_bayar, 0, ',', '.') . "*"
            . ($tagihan->nominal_denda > 0 ? " (termasuk denda Rp " . number_format($tagihan->nominal_denda, 0, ',', '.') . ")" : "") . "\n"
            . "Rekening tujuan: {$infoRekening}\n\n"
            . "Mohon segera melakukan pembayaran dan upload bukti bayar di portal penghuni. Terima kasih!";

        $linkWa = $this->buatLinkWa($tagihan->penghuni->user->no_wa, $pesan);

        return redirect()->away($linkWa);
    }

    // ================= MANAJEMEN KELUHAN FASILITAS =================
    public function keluhanIndex()
    {
        $keluhans = Keluhan::with(['penghuni.user', 'kamar'])
            ->orderByRaw("FIELD(status, 'menunggu', 'diproses', 'selesai')")
            ->latest()
            ->get();

        return view('pemilik.keluhan', compact('keluhans'));
    }

    public function keluhanUpdate(Request $request, Keluhan $keluhan)
    {
        $request->validate([
            'status'          => 'required|in:menunggu,diproses,selesai',
            'biaya_perbaikan' => 'nullable|numeric|min:0',
            'catatan_pemilik' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $keluhan) {
            $biaya = (int) ($request->biaya_perbaikan ?? 0);
            $statusLama = $keluhan->status;

            $keluhan->update([
                'status'          => $request->status,
                'biaya_perbaikan' => $biaya,
                'catatan_pemilik' => $request->catatan_pemilik,
            ]);

            if ($request->status === 'selesai' && $biaya > 0 && $statusLama !== 'selesai') {
                Keuangan::create([
                    'tanggal'    => now()->toDateString(),
                    'jenis'      => 'pengeluaran',
                    'kategori'   => 'Perbaikan Fasilitas',
                    'nominal'    => $biaya,
                    'keterangan' => "Perbaikan Kamar {$keluhan->kamar->nomor_kamar}: {$keluhan->judul}",
                    'referensi'  => 'KLH-' . $keluhan->id,
                ]);
            }
        });

        return back()->with('success', 'Status keluhan berhasil diperbarui.');
    }

    // ================= BUKU KAS KEUANGAN =================
    public function keuanganIndex(Request $request)
    {
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $keuangans = Keuangan::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $totalPemasukan   = $keuangans->where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = $keuangans->where('jenis', 'pengeluaran')->sum('nominal');
        $saldoBersih      = $totalPemasukan - $totalPengeluaran;

        return view('pemilik.keuangan', compact('keuangans', 'totalPemasukan', 'totalPengeluaran', 'saldoBersih', 'bulan', 'tahun'));
    }

    public function keuanganStore(Request $request)
    {
        $request->validate([
            'tanggal'    => 'required|date',
            'jenis'      => 'required|in:pemasukan,pengeluaran',
            'kategori'   => 'required|string|max:50',
            'nominal'    => 'required|numeric|min:1',
            'keterangan' => 'required|string|max:255',
        ]);

        Keuangan::create($request->only('tanggal', 'jenis', 'kategori', 'nominal', 'keterangan'));
        return back()->with('success', 'Transaksi keuangan berhasil dicatat ke Buku Kas.');
    }

    public function keuanganDestroy(Keuangan $keuangan)
    {
        $keuangan->delete();
        return back()->with('success', 'Catatan transaksi berhasil dihapus.');
    }

    public function keuanganExportCsv(Request $request)
    {
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $keuangans = Keuangan::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'asc')
            ->get();

        $namaFile = "Laporan_Keuangan_Kosan_Piko_{$tahun}_{$bulan}.csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$namaFile",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0",
        ];

        $callback = function () use ($keuangans) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['Tanggal', 'Jenis Transaksi', 'Kategori', 'Keterangan', 'Nominal (Rp)', 'Referensi']);

            foreach ($keuangans as $kas) {
                fputcsv($file, [
                    $kas->tanggal,
                    strtoupper($kas->jenis),
                    $kas->kategori,
                    $kas->keterangan,
                    $kas->nominal,
                    $kas->referensi ?? '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function keuanganCetak(Request $request)
    {
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $keuangans = Keuangan::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'asc')
            ->get();

        $totalPemasukan   = $keuangans->where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = $keuangans->where('jenis', 'pengeluaran')->sum('nominal');
        $saldoBersih      = $totalPemasukan - $totalPengeluaran;
        $pengaturan       = Pengaturan::first();

        return view('pemilik.keuangan_cetak', compact(
            'keuangans', 'totalPemasukan', 'totalPengeluaran', 'saldoBersih', 'bulan', 'tahun', 'pengaturan'
        ));
    }

    // ================= PENGATURAN DENDA & PENGUMUMAN =================
    public function pengaturanIndex()
    {
        $pengaturan = Pengaturan::first();
        $pengumumans = Pengumuman::latest()->get();
        return view('pemilik.pengaturan', compact('pengaturan', 'pengumumans'));
    }

    public function pengaturanUpdate(Request $request)
    {
        $request->validate([
            'nama_kos'          => 'required|string|max:100',
            'grace_period_hari' => 'required|integer|min:0|max:30',
            'denda_per_hari'    => 'required|numeric|min:0',
            'info_rekening'     => 'required|string|max:255',
        ]);

        $pengaturan = Pengaturan::first();
        $pengaturan->update($request->only('nama_kos', 'grace_period_hari', 'denda_per_hari', 'info_rekening'));

        return back()->with('success', 'Pengaturan kos & aturan denda berhasil disimpan.');
    }

    public function pengumumanStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:120',
            'isi'   => 'required|string',
        ]);

        Pengumuman::create([
            'judul'    => $request->judul,
            'isi'      => $request->isi,
            'is_aktif' => true,
        ]);

        return back()->with('success', 'Pengumuman baru berhasil dipublikasikan ke dashboard penghuni.');
    }

    public function pengumumanDestroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }

    public function akunUpdate(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'no_wa'    => 'nullable|string|max:20',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $dataUpdate = [
            'name'  => $request->name,
            'email' => $request->email,
            'no_wa' => $request->no_wa,
        ];

        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($request->password);
        }

        $user->update($dataUpdate);

        return back()->with('success', 'Profil akun & password pemilik berhasil diperbarui.');
    }
}
    

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Tagihan;
use App\Models\Keluhan;
use App\Models\Pengumuman;
use App\Models\Pengaturan;

class PenghuniController extends Controller
{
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

    public function dashboard()
    {
        $this->sinkronDendaOtomatis();

        $user = Auth::user();
        $penghuni = $user->penghuni()->with(['kamar', 'tagihans', 'keluhans'])->first();
        $pengaturan = Pengaturan::first();
        $pengumumans = Pengumuman::where('is_aktif', true)->latest()->get();

        return view('penghuni.dashboard', compact('user', 'penghuni', 'pengaturan', 'pengumumans'));
    }

    public function uploadBuktiBayar(Request $request, Tagihan $tagihan)
    {
        $penghuni = Auth::user()->penghuni;
        if (!$penghuni || $tagihan->penghuni_id !== $penghuni->id) {
            abort(403);
        }

        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

        $tagihan->update([
            'bukti_bayar' => $path,
            'status'      => 'menunggu_verifikasi',
        ]);

        return back()->with('success', 'Bukti transfer berhasil diunggah! Menunggu verifikasi dari Pemilik Kos.');
    }

    public function cetakKuitansi(Tagihan $tagihan)
    {
        $penghuni = Auth::user()->penghuni;
        if (!$penghuni || $tagihan->penghuni_id !== $penghuni->id || $tagihan->status !== 'lunas') {
            abort(403, 'Kuitansi hanya tersedia untuk tagihan Anda yang sudah berstatus LUNAS.');
        }

        $pengaturan = Pengaturan::first();
        $tagihan->load(['penghuni.user', 'kamar']);

        return view('penghuni.kuitansi', compact('tagihan', 'pengaturan'));
    }

    public function kirimKeluhan(Request $request)
    {
        $penghuni = Auth::user()->penghuni;
        if (!$penghuni) abort(403);

        $request->validate([
            'judul'        => 'required|string|max:100',
            'deskripsi'    => 'required|string',
            'prioritas'    => 'required|in:rendah,sedang,darurat',
            'foto_keluhan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pathFoto = null;
        if ($request->hasFile('foto_keluhan')) {
            $pathFoto = $request->file('foto_keluhan')->store('foto-keluhan', 'public');
        }

        Keluhan::create([
            'penghuni_id'  => $penghuni->id,
            'kamar_id'     => $penghuni->kamar_id,
            'judul'        => $request->judul,
            'deskripsi'    => $request->deskripsi,
            'prioritas'    => $request->prioritas,
            'foto_keluhan' => $pathFoto,
            'status'       => 'menunggu',
        ]);

        return back()->with('success', 'Laporan keluhan berhasil dikirim ke Pemilik Kos.');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        return view('validasi-acara', [
            'nama_acara' => null,
            'mulai' => null,
            'selesai' => null,
            'pesan' => null,
            'status' => null
        ]);
    }

    public function simpan(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_acara' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
        ]);

        $nama    = $request->nama_acara;
        $mulai  = $request->tanggal_mulai;
        $selesai = $request->tanggal_selesai;

        // Validasi logika tanggal
        if ($selesai < $mulai) {
            $status = 'error';
            $pesan = 'Tanggal selesai acara tidak boleh lebih awal dari tanggal mulai.';
        } else {
            $status = 'success';
            $pesan = 'Acara berhasil divalidasi dan disimpan.';
        }

        return view('validasi-acara', [
            'nama_acara' => $nama,
            'mulai' => $mulai,
            'selesai' => $selesai,
            'pesan' => $pesan,
            'status' => $status
        ]);
    }
}

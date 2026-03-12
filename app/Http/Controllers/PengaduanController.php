<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    // Tampilkan form
    public function create()
    {
        return view('pengaduan.create');
    }

    // Simpan pengaduan
    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'alamat' => 'required',
        'jenis_kelamin' => 'required',
        'perusahaan' => 'required',
        'no_hp' => 'required|numeric',
        'isi_pengaduan' => 'required',
        'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
    ]);

    $data = [
    'user_id' => auth()->id(),
    'nama' => $request->nama,
    'alamat' => $request->alamat,
    'jenis_kelamin' => $request->jenis_kelamin,
    'perusahaan' => $request->perusahaan,
    'no_hp' => $request->no_hp,
    'isi_pengaduan' => $request->isi_pengaduan,
    'status' => 'menunggu_verifikasi'
    ];


    if ($request->hasFile('bukti')) {
        $file = $request->file('bukti');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads'), $filename);
        $data['bukti'] = $filename;
    }

    Pengaduan::create($data);

    return redirect()->back()
        ->with('success', 'Pengaduan berhasil dikirim');
    }

    public function index()
    {
    $data = Pengaduan::where('user_id', Auth::id())->latest()->get();

    return view('dashboard', compact('data'));
    }
}
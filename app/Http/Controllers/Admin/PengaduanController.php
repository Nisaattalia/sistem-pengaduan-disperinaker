<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    // Tampilkan semua pengaduan
    public function index()
    {
         $data = Pengaduan::orderBy('created_at', 'desc')->get();
        return view('admin.pengaduan.index', compact('data'));
    }

    // Hapus pengaduan
    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->delete();

        return redirect()->back()
            ->with('success', 'Pengaduan berhasil dihapus');
    }

    public function updateStatus(Request $request, $id)
    {
    $pengaduan = Pengaduan::findOrFail($id);
    $pengaduan->status = $request->status;
    $pengaduan->save();

    return redirect()->back()->with('success','Status berhasil diperbarui');
    }
}
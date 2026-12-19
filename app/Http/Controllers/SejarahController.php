<?php

namespace App\Http\Controllers;

use App\Models\Timeline;
use App\Models\Pahlawan;
use Illuminate\Http\Request;

class SejarahController extends Controller
{
    public function index()
    {
        $timelines = Timeline::orderBy('id', 'asc')->get();
        $pahlawans = Pahlawan::all();
        return view('sejarah.index', compact('timelines', 'pahlawans'));
    }

    public function adminDashboard()
    {
        $timelines = Timeline::orderBy('id', 'desc')->get();
        $pahlawans = Pahlawan::all();
        return view('sejarah.admin', compact('timelines', 'pahlawans'));
    }

    public function storeTimeline(Request $request)
    {
        $request->validate(['waktu' => 'required', 'judul' => 'required', 'deskripsi' => 'required', 'posisi' => 'required']);
        Timeline::create($request->all());
        return redirect()->route('admin.dashboard')->with('success', 'Kronologi berhasil ditambahkan!');
    }

    public function storePahlawan(Request $request)
    {
        $request->validate(['nama' => 'required', 'jabatan' => 'required', 'inisial' => 'required|max:3']);
        Pahlawan::create($request->all());
        return redirect()->route('admin.dashboard')->with('success', 'Pahlawan berhasil ditambahkan!');
    }

    public function destroyTimeline($id)
    {
        Timeline::findOrFail($id)->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Kronologi berhasil dihapus!');
    }

    public function destroyPahlawan($id)
    {
        Pahlawan::findOrFail($id)->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Pahlawan berhasil dihapus!');
    }
}
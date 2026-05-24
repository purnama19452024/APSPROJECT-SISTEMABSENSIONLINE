<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route(route_prefix() . '.dashboard')
                ->with('error', 'Hanya admin yang dapat mengakses pengaturan.');
        }

        return view('admin.settings.index');
    }

    public function update(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route(route_prefix() . '.dashboard')
                ->with('error', 'Hanya admin yang dapat mengakses pengaturan.');
        }

        $request->validate([
            'nama_aplikasi' => 'required|string|max:255',
        ]);

        session(['nama_aplikasi' => $request->nama_aplikasi]);

        return redirect()->route(route_prefix() . '.settings.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}

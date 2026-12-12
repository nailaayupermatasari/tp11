<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function index()
    {
        return view('form');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'nim' => 'required|string',
        ]);

        $request->session()->put('nama', $request->nama);
        $request->session()->put('nim', $request->nim);

        return redirect()->route('hasil');
    }

    public function hasil(Request $request)
    {
        if (!$request->session()->has('nama')) {
            return redirect()->route('form');
        }

        return view('hasil', [
            'nama' => $request->session()->get('nama'),
            'nim' => $request->session()->get('nim'),
        ]);
    }

    public function hapus(Request $request)
    {
        $request->session()->forget(['nama', 'nim']);

        return redirect()->route('form');
    }
}

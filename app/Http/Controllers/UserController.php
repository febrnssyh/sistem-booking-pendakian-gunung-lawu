<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\News;

class UserController extends Controller
{
    public function index()
    {
        $news = News::orderBy('published_date', 'desc')->take(3)->get();
        return view('home', compact('news'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'no_HP' => 'required|string|max:15',
            'no_telp_darurat' => 'required|string|max:15',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'berat_badan' => 'required|numeric',
            'tinggi_badan' => 'required|numeric',
            'alamat' => 'required|string',
        ]);

        $user->update([
            'name' => $request->name,
            'no_HP' => $request->no_HP,
            'no_telp_darurat' => $request->no_telp_darurat,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'alamat' => $request->alamat,
        ]);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}

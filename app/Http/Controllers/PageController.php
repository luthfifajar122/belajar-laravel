<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class PageController extends Controller
{
    public function home()
    {
       $search = request()->query('search');
         if ($search) {
              $mahasiswa = Mahasiswa::where('nama', 'like', '%' . $search . '%')->get();
         } else {
              $mahasiswa = Mahasiswa::all();
         }
          return view('home', compact('mahasiswa'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
    public function form()
    {
        return view('form');
    }
    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|min:3',
            'jurusan' => 'required'
        ]);
    
        Mahasiswa::create([
            'nama' => $request->nama,
            'jurusan' => $request->jurusan
        ]);
    
        return redirect('/');
    }
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::find($id);
        return view('edit', compact('mahasiswa'));
    }
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        $mahasiswa->nama = $request->nama;
        $mahasiswa->jurusan = $request->jurusan;
        $mahasiswa->save();

        return redirect('/')->with('success', 'Data berhasil diupdate');
    }
    public function delete($id)
    {
        $mahasiswa = Mahasiswa::find($id);
        $mahasiswa->delete();

        return redirect('/')->with('success', 'Data berhasil dihapus');
    }
    public function dashboard()
    {
        $totalMahasiswa = Mahasiswa::count();
        return view('dashboard', compact('totalMahasiswa'));
    }
}
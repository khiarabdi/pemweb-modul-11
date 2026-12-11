<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|digits_between:5,15',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nim.required'  => 'NIM wajib diisi.',
            'nim.digits_between' => 'NIM harus berupa angka (5-15 digit).',
        ]);

        Mahasiswa::simpan($data['nama'], $data['nim']);

        return redirect()->route('tampil')->with('success', 'Data berhasil disimpan ke session');
    }

    public function tampil()
    {
        $mahasiswa = Mahasiswa::ambil();

        if (!$mahasiswa) {
            return redirect()->route('form');
        }

        return view('tampil', ['mahasiswa' => $mahasiswa]);
    }

    public function hapus()
    {
        Mahasiswa::hapus();

        return redirect()->route('form');
    }
}
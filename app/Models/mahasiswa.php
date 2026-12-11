<?php

namespace App\Models;

class Mahasiswa
{
    public static function simpan(string $nama, string $nim): void
    {
        session(['mahasiswa' => ['nama' => $nama, 'nim' => $nim]]);
    }

    public static function ambil(): ?array
    {
        return session('mahasiswa');
    }

    public static function hapus(): void
    {
        session()->forget('mahasiswa');
    }
}
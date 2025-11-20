<?php

namespace App\Http\Controllers;

use App\Models\Pendidikan;
use App\Models\Pengalaman;
use App\Models\Keahlian;
use App\Models\Portofolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Untuk tabel biodata

class CvController extends Controller
{
    public function index()
    {
        // Ambil data dari tabel biodata (karena hanya satu baris, gunakan first())
        $biodata = DB::table('biodata')->first();

        // Ambil semua data dari tabel lainnya
        $pendidikan = Pendidikan::all();
        $pengalaman = Pengalaman::all();
        $keahlian = Keahlian::all();
        $portofolio = Portofolio::all();

        // Kirim semua data ke View
        return view('cv', compact('biodata', 'pendidikan', 'pengalaman', 'keahlian', 'portofolio'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Service;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use App\Models\WorkExperience;
use App\Models\Gallery;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Ambil data Profile (kita asumsikan cuma ada 1 data profile utama)
        $profile = Profile::first();

        // 2. Ambil semua data Organisasi
        $organizations = Service::all(); 

        // 3. Ambil semua data Portfolio
        $portfolios = Portfolio::all();

        // 2. AMBIL DATA PENGALAMAN KERJA
        $experiences = WorkExperience::all();

        $galleries = Gallery::latest()->get();

        // 4. Kirim semua data ke View 'home'
        return view('home', [
        'profile' => $profile,
        'experiences' => $experiences,
        'portfolios' => $portfolios,
        'organizations' => $organizations,
        'galleries' => $galleries, // <--- Kirim ke view
    ]);
    }
}
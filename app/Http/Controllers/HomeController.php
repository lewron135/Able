<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Halaman depan: penjelasan singkat tentang Able, untuk semua pengunjung. */
    public function __invoke(): View
    {
        return view('home', ['accommodations' => Accommodation::orderBy('id')->get()]);
    }
}

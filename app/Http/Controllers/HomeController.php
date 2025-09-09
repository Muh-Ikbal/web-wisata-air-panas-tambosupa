<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galery;
use App\Models\Facility;
use App\Models\Contact;
use App\Models\Sejarah;
use App\Models\Banner;
use App\Models\Attractiveness;
use App\Models\Artikel;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $galeries = Galery::orderBy('created_at','desc')
            ->take(10)
            ->get();
        $facilities = Facility::orderBy('created_at','desc')
            ->get();
        $contact = Contact::latest('id')->first();
        $sejarah = Sejarah::latest('id')->first();
        $dayaTarik = Attractiveness::latest('id')->first();
        $banner = Banner::latest('id')->first();
        $artikel = Artikel::latest('id')->first();

        return view('welcome', compact('galeries', 'facilities', 'contact', 'sejarah', 'dayaTarik','banner', 'artikel'));
    }
}

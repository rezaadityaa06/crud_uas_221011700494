<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    // halaman depan (tanpa login)
    public function index()
    {
        $campaigns = Campaign::all();
        return view('home', compact('campaigns'));
    }

    // halaman detail campaign
    public function detail($id)
    {
        $campaign = Campaign::findOrFail($id);
        return view('detail', compact('campaign'));
    }

    // tampilkan gambar dari folder storage
    public function gambar($id)
    {
        $campaign = Campaign::findOrFail($id);

        if (!$campaign->gambar || !Storage::disk('public')->exists($campaign->gambar)) {
            return response()->file(public_path('images/no-image.png'));
        }

        return response()->file(Storage::disk('public')->path($campaign->gambar));
    }
}
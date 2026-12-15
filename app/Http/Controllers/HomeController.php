<?php

namespace App\Http\Controllers;

use App\Models\Campaign;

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

    // tampilkan gambar dari database
    public function gambar($id)
    {
        $campaign = Campaign::findOrFail($id);

        if (!$campaign->gambar) {
            return response()->file(public_path('images/no-image.png'));
        }

        $isi = base64_decode($campaign->gambar);
        $tipe = (new \finfo(FILEINFO_MIME_TYPE))->buffer($isi);

        return response($isi)->header('Content-Type', $tipe);
    }
}
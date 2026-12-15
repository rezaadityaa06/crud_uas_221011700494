<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CampaignController extends Controller
{
    // daftar campaign
    public function index()
    {
        $campaigns = Campaign::all();
        return view('campaigns.index', compact('campaigns'));
    }

    // form tambah
    public function create()
    {
        return view('campaigns.create');
    }

    // simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'id_campaign' => 'required|max:20|unique:campaigns,id_campaign',
            'gambar'      => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'nama_produk' => 'required|max:100',
            'platform'    => 'required',
            'durasi'      => 'required|integer|min:1',
            'biaya'       => 'required|numeric|min:0',
        ], [
            'required' => ':attribute wajib diisi.',
            'unique'   => ':attribute sudah dipakai.',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus jpg, jpeg, atau png.',
            'integer'  => ':attribute harus angka.',
            'numeric'  => ':attribute harus angka.',
            'max'      => ':attribute terlalu panjang/besar.',
            'min'      => ':attribute minimal :min.',
        ]);

        $data = $request->only(['id_campaign', 'nama_produk', 'platform', 'durasi', 'biaya']);
        $data['gambar'] = $request->file('gambar')->store('campaigns', 'public');

        Campaign::create($data);

        return redirect()->route('campaigns.index')->with('success', 'Data berhasil ditambahkan');
    }

    // form edit
    public function edit($id)
    {
        $campaign = Campaign::findOrFail($id);
        return view('campaigns.edit', compact('campaign'));
    }

    // update data
    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $request->validate([
            'id_campaign' => 'required|max:20|unique:campaigns,id_campaign,' . $campaign->id,
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_produk' => 'required|max:100',
            'platform'    => 'required',
            'durasi'      => 'required|integer|min:1',
            'biaya'       => 'required|numeric|min:0',
        ], [
            'required' => ':attribute wajib diisi.',
            'unique'   => ':attribute sudah dipakai.',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus jpg, jpeg, atau png.',
            'integer'  => ':attribute harus angka.',
            'numeric'  => ':attribute harus angka.',
            'max'      => ':attribute terlalu panjang/besar.',
            'min'      => ':attribute minimal :min.',
        ]);

        $data = $request->only(['id_campaign', 'nama_produk', 'platform', 'durasi', 'biaya']);

        // kalau upload gambar baru, hapus gambar lama
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($campaign->gambar);
            $data['gambar'] = $request->file('gambar')->store('campaigns', 'public');
        }

        $campaign->update($data);

        return redirect()->route('campaigns.index')->with('success', 'Data berhasil diupdate');
    }

    // hapus data
    public function destroy($id)
    {
        $campaign = Campaign::findOrFail($id);
        Storage::disk('public')->delete($campaign->gambar);
        $campaign->delete();

        return redirect()->route('campaigns.index')->with('success', 'Data berhasil dihapus');
    }

    // export laporan pdf
    public function exportPdf()
    {
        $campaigns = Campaign::all();
        $pdf = Pdf::loadView('campaigns.pdf', compact('campaigns'))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-campaign.pdf');
    }
}

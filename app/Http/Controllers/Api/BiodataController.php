<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Biodata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BiodataController extends Controller
{
    public function index()
    {
        $biodatas = Biodata::latest()->get();
        return response()->json([
            'status' => 'success',
            'data' => $biodatas
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|string|max:50',
            'agama' => 'nullable|string|max:50',
            'kewarganegaraan' => 'nullable|string|max:100',
            
            // JSON Arrays
            'pendidikan_formal' => 'nullable|array',
            'kontak_darurat' => 'nullable|array',
            'prestasi' => 'nullable|array',
            'sosial_media' => 'nullable|array',
            
            // Files
            'foto_profil' => 'nullable|image|max:5120',
            'foto_background' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('foto_profil')) {
            $path = $request->file('foto_profil')->store('biodata_images', 'public');
            $data['foto_profil'] = Storage::url($path);
        }

        if ($request->hasFile('foto_background')) {
            $path = $request->file('foto_background')->store('biodata_images', 'public');
            $data['foto_background'] = Storage::url($path);
        }

        $biodata = Biodata::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Biodata berhasil ditambahkan!',
            'data' => $biodata
        ], 201);
    }

    public function show($id)
    {
        $biodata = Biodata::find($id);

        if (!$biodata) {
            return response()->json([
                'status' => 'error',
                'message' => 'Biodata tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $biodata
        ]);
    }

    public function update(Request $request, $id)
    {
        $biodata = Biodata::find($id);

        if (!$biodata) {
            return response()->json([
                'status' => 'error',
                'message' => 'Biodata tidak ditemukan',
            ], 404);
        }

        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|string|max:50',
            'agama' => 'nullable|string|max:50',
            'kewarganegaraan' => 'nullable|string|max:100',
            
            // JSON Arrays
            'pendidikan_formal' => 'nullable|array',
            'kontak_darurat' => 'nullable|array',
            'prestasi' => 'nullable|array',
            'sosial_media' => 'nullable|array',

            // Files
            'foto_profil' => 'nullable|image|max:5120',
            'foto_background' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama
            if ($biodata->foto_profil) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $biodata->foto_profil));
            }
            $path = $request->file('foto_profil')->store('biodata_images', 'public');
            $data['foto_profil'] = Storage::url($path);
        }

        if ($request->hasFile('foto_background')) {
            // Hapus background lama
            if ($biodata->foto_background) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $biodata->foto_background));
            }
            $path = $request->file('foto_background')->store('biodata_images', 'public');
            $data['foto_background'] = Storage::url($path);
        }

        $biodata->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Biodata berhasil diperbarui!',
            'data' => $biodata
        ]);
    }

    public function destroy($id)
    {
        $biodata = Biodata::find($id);

        if (!$biodata) {
            return response()->json([
                'status' => 'error',
                'message' => 'Biodata tidak ditemukan',
            ], 404);
        }

        if ($biodata->foto_profil) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $biodata->foto_profil));
        }
        if ($biodata->foto_background) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $biodata->foto_background));
        }

        $biodata->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Biodata berhasil dihapus!'
        ]);
    }
}

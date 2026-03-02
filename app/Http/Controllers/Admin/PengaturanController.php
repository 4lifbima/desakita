<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function profile()
    {
        $user = auth()->user()->load('profile');
        return view('admin.pengaturan.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'nullable|max:100',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'no_telepon' => 'nullable|max:15',
        ]);

        auth()->user()->update(['email' => $request->email]);

        auth()->user()->profile()->updateOrCreate(
            ['user_id' => auth()->id()],
            $request->only(['nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'alamat', 'no_telepon'])
        );

        return redirect()->back()->with('success', 'Profil berhasil disimpan.');
    }

    public function website()
    {
        $settings = Setting::pluck('value', 'key');
        return view('admin.pengaturan.website', compact('settings'));
    }

    public function updateWebsite(Request $request)
    {
        $keys = ['nama_desa', 'kecamatan', 'kabupaten', 'provinsi', 'kode_pos', 'alamat_kantor', 'telepon', 'email', 'website', 'nama_kepala_desa'];
        foreach ($keys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }
        return redirect()->back()->with('success', 'Pengaturan website berhasil disimpan.');
    }
}

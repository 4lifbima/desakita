@extends('layouts.admin')
@section('title', 'Pengaturan Profil')
@section('breadcrumb')<span class="text-primary font-semibold">Pengaturan</span>@endsection
@section('content')
<div class="mb-6"><h1 class="text-2xl font-bold text-primary">Pengaturan Profil</h1></div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 text-center">
        <div class="w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center mx-auto mb-4">
            <span class="text-2xl font-bold text-primary">{{ strtoupper(substr(auth()->user()->name ?? auth()->user()->username, 0, 2)) }}</span>
        </div>
        <h2 class="text-lg font-bold text-gray-800">{{ auth()->user()->name ?? auth()->user()->username }}</h2>
        <p class="text-sm text-primary font-medium mt-1">{{ auth()->user()->role_label }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ auth()->user()->email }}</p>
        <div class="mt-4 pt-4 border-t border-gray-100 space-y-3">
            <a href="{{ route('admin.pengaturan.website') }}" class="block text-sm text-primary font-medium hover:underline">Pengaturan Website →</a>
        </div>
    </div>
    <div class="lg:col-span-2">
        <form action="{{ route('admin.pengaturan.profile.update') }}" method="POST">
            @csrf @method('PUT')
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
                <h2 class="text-base font-bold text-gray-800 mb-4">Informasi Profil</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->profile?->nama_lengkap ?? $user->name) }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3.5 py-2.5 bg-gray-50 border @error('email') border-red-400 @else border-gray-200 @enderror rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Telepon</label>
                        <input type="text" name="no_telepon" value="{{ old('no_telepon', $user->profile?->no_telepon) }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                            <option value="">Pilih</option>
                            <option value="L" {{ old('jenis_kelamin', $user->profile?->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $user->profile?->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $user->profile?->tempat_lahir) }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->profile?->tanggal_lahir?->format('Y-m-d')) }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat</label>
                        <textarea name="alamat" rows="3" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary resize-none">{{ old('alamat', $user->profile?->alamat) }}</textarea>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary/90 shadow-md shadow-primary/25 flex items-center gap-2">
                        <iconify-icon icon="solar:diskette-linear" width="16"></iconify-icon> Simpan Profil
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

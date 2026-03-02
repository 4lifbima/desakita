@extends('layouts.admin')
@section('title', isset($user) ? 'Edit User' : 'Tambah User')
@section('breadcrumb')
<a href="{{ route('admin.users.index') }}" class="hover:text-primary">Manajemen User</a>
<iconify-icon icon="solar:alt-arrow-right-linear" width="14" class="mx-1.5"></iconify-icon>
<span class="text-primary font-semibold">{{ isset($user) ? 'Edit' : 'Tambah' }}</span>
@endsection
@section('content')
<div class="mb-6"><h1 class="text-2xl font-bold text-primary">{{ isset($user) ? 'Edit User' : 'Tambah User Baru' }}</h1></div>
<form action="{{ isset($user) ? route('admin.users.update', $user->id) : route('admin.users.store') }}" method="POST">
    @csrf @if(isset($user)) @method('PUT') @endif
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Username <span class="text-red-500">*</span></label>
                <input type="text" name="username" value="{{ old('username', $user->username ?? '') }}" required class="w-full px-3.5 py-2.5 bg-gray-50 border @error('username') border-red-400 @else border-gray-200 @enderror rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                @error('username')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="w-full px-3.5 py-2.5 bg-gray-50 border @error('email') border-red-400 @else border-gray-200 @enderror rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Role <span class="text-red-500">*</span></label>
                <select name="role" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    @foreach(['super_admin'=>'Super Admin','admin_desa'=>'Admin Desa','kepala_desa'=>'Kepala Desa','staff'=>'Staff','masyarakat'=>'Masyarakat'] as $k => $v)
                    <option value="{{ $k }}" {{ old('role', $user->role ?? '') == $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password {{ isset($user) ? '(Kosongkan jika tidak diubah)' : '' }} {{ !isset($user) ? ' *' : '' }}</label>
                <input type="password" name="password" {{ !isset($user) ? 'required' : '' }} minlength="8" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            @if(!isset($user))
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            @endif
            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary">
                <label for="is_active" class="text-sm font-medium text-gray-700">Akun Aktif</label>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-3 mt-5">
        <a href="{{ route('admin.users.index') }}" class="px-6 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary/90 shadow-md shadow-primary/25 flex items-center gap-2">
            <iconify-icon icon="solar:diskette-linear" width="16"></iconify-icon>
            {{ isset($user) ? 'Update User' : 'Buat Akun' }}
        </button>
    </div>
</form>
@endsection

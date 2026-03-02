@extends('layouts.admin')
@section('title', isset($penduduk) ? 'Edit Penduduk' : 'Tambah Penduduk')
@section('breadcrumb')
<a href="{{ route('admin.penduduk.index') }}" class="hover:text-primary">Penduduk</a>
<iconify-icon icon="solar:alt-arrow-right-linear" width="14" class="mx-1.5"></iconify-icon>
<span class="text-primary font-semibold">{{ isset($penduduk) ? 'Edit Data' : 'Tambah Data' }}</span>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-primary">{{ isset($penduduk) ? 'Edit Data Penduduk' : 'Tambah Data Penduduk' }}</h1>
    <p class="text-sm text-gray-400 mt-0.5">Isi formulir dengan data yang lengkap dan benar</p>
</div>

<form action="{{ isset($penduduk) ? route('admin.penduduk.update', $penduduk->id) : route('admin.penduduk.store') }}" method="POST">
    @csrf
    @if(isset($penduduk)) @method('PUT') @endif

    {{-- Tab Navigation --}}
    <div class="flex gap-1 mb-5 bg-gray-100 p-1 rounded-xl w-fit">
        @foreach([['tab-diri','Data Diri'],['tab-alamat','Alamat'],['tab-kesehatan','Kesehatan']] as $t)
        <button type="button" onclick="switchTab('{{ $t[0] }}')" id="btn-{{ $t[0] }}" class="tab-btn px-4 py-2 rounded-lg text-sm font-medium transition-all">{{ $t[1] }}</button>
        @endforeach
    </div>

    {{-- Tab: Data Diri --}}
    <div id="tab-diri" class="tab-panel bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-5">
        <h2 class="text-sm font-bold text-primary mb-5 uppercase tracking-wide">Identitas Diri</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @php
            function formField($name, $label, $type='text', $value='', $required=false, $placeholder='') {
                $val = old($name, $value);
                $req = $required ? 'required' : '';
                echo '<div><label class="block text-xs font-semibold text-gray-600 mb-1.5">'.$label.($required?' <span class="text-red-500">*</span>':'').'</label><input type="'.$type.'" name="'.$name.'" value="'.e($val).'" '.$req.' placeholder="'.$placeholder.'" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"></div>';
            }
            @endphp
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">NIK <span class="text-red-500">*</span></label>
                <input type="text" name="nik" value="{{ old('nik', $penduduk->nik ?? '') }}" required maxlength="16" placeholder="16 digit NIK" class="w-full px-3.5 py-2.5 bg-gray-50 border @error('nik') border-red-400 bg-red-50 @else border-gray-200 @enderror rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                @error('nik')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. KK</label>
                <input type="text" name="no_kk" value="{{ old('no_kk', $penduduk->no_kk ?? '') }}" maxlength="16" placeholder="16 digit No. KK" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $penduduk->nama_lengkap ?? '') }}" required class="w-full px-3.5 py-2.5 bg-gray-50 border @error('nama_lengkap') border-red-400 @else border-gray-200 @enderror rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                @error('nama_lengkap')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jenis Kelamin <span class="text-red-500">*</span></label>
                <select name="jenis_kelamin" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="">Pilih</option>
                    <option value="L" {{ old('jenis_kelamin', $penduduk->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin', $penduduk->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $penduduk->tempat_lahir ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', isset($penduduk) ? $penduduk->tanggal_lahir?->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Agama</label>
                <select name="agama" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="">Pilih Agama</option>
                    @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $a)
                    <option {{ old('agama', $penduduk->agama ?? '') == $a ? 'selected' : '' }}>{{ $a }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status Perkawinan</label>
                <select name="status_perkawinan" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    @foreach(['Belum Kawin','Kawin','Cerai Hidup','Cerai Mati'] as $s)
                    <option {{ old('status_perkawinan', $penduduk->status_perkawinan ?? '') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pekerjaan</label>
                <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $penduduk->pekerjaan ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pendidikan Terakhir</label>
                <input type="text" name="pendidikan_terakhir" value="{{ old('pendidikan_terakhir', $penduduk->pendidikan_terakhir ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Telepon</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon', $penduduk->no_telepon ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $penduduk->email ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
        </div>
    </div>

    {{-- Tab: Alamat --}}
    <div id="tab-alamat" class="tab-panel hidden bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-5">
        <h2 class="text-sm font-bold text-primary mb-5 uppercase tracking-wide">Data Alamat</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat KTP</label>
                <textarea name="alamat_ktp" rows="3" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary resize-none">{{ old('alamat_ktp', $penduduk->alamat_ktp ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">RT</label>
                <input type="text" name="rt" value="{{ old('rt', $penduduk->rt ?? '') }}" maxlength="3" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">RW</label>
                <input type="text" name="rw" value="{{ old('rw', $penduduk->rw ?? '') }}" maxlength="3" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Dusun</label>
                <input type="text" name="dusun" value="{{ old('dusun', $penduduk->dusun ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Desa/Kelurahan</label>
                <input type="text" name="desa" value="{{ old('desa', $penduduk->desa ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kecamatan</label>
                <input type="text" name="kecamatan" value="{{ old('kecamatan', $penduduk->kecamatan ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kabupaten/Kota</label>
                <input type="text" name="kabupaten" value="{{ old('kabupaten', $penduduk->kabupaten ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Provinsi</label>
                <input type="text" name="provinsi" value="{{ old('provinsi', $penduduk->provinsi ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kode Pos</label>
                <input type="text" name="kode_pos" value="{{ old('kode_pos', $penduduk->kode_pos ?? '') }}" maxlength="6" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
        </div>
    </div>

    {{-- Tab: Kesehatan --}}
    <div id="tab-kesehatan" class="tab-panel hidden bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-5">
        <h2 class="text-sm font-bold text-primary mb-5 uppercase tracking-wide">Data Kesehatan & Sosial</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Golongan Darah</label>
                <select name="golongan_darah" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    @foreach(['Tidak Tahu','A','B','AB','O'] as $g)
                    <option {{ old('golongan_darah', $penduduk->golongan_darah ?? 'Tidak Tahu') == $g ? 'selected' : '' }}>{{ $g }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">BPJS Kesehatan</label>
                <select name="bpjs_kesehatan" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="Tidak" {{ old('bpjs_kesehatan', $penduduk->bpjs_kesehatan ?? 'Tidak') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                    <option value="Ya" {{ old('bpjs_kesehatan', $penduduk->bpjs_kesehatan ?? '') == 'Ya' ? 'selected' : '' }}>Ya</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. BPJS</label>
                <input type="text" name="no_bpjs" value="{{ old('no_bpjs', $penduduk->no_bpjs ?? '') }}" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Penerima Bansos</label>
                <select name="penerima_bansos" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="Tidak" {{ old('penerima_bansos', $penduduk->penerima_bansos ?? 'Tidak') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                    <option value="Ya" {{ old('penerima_bansos', $penduduk->penerima_bansos ?? '') == 'Ya' ? 'selected' : '' }}>Ya</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Cacat Fisik</label>
                <select name="cacat_fisik" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    @foreach(['Tidak Ada','Tuna Netra','Tuna Rungu','Tuna Wicara','Tuna Daksa','Tuna Grahita','Lainnya'] as $c)
                    <option {{ old('cacat_fisik', $penduduk->cacat_fisik ?? 'Tidak Ada') == $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Penyakit Kronis</label>
                <textarea name="penyakit_kronis" rows="3" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary resize-none">{{ old('penyakit_kronis', $penduduk->penyakit_kronis ?? '') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Form Buttons --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.penduduk.index') }}" class="px-6 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary/90 shadow-md shadow-primary/25 transition-all flex items-center gap-2">
            <iconify-icon icon="solar:diskette-linear" width="16"></iconify-icon>
            {{ isset($penduduk) ? 'Update Data' : 'Simpan Data' }}
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
function switchTab(id) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
    document.querySelectorAll('.tab-btn').forEach(b => { b.classList.remove('bg-white','shadow-sm','text-primary','font-semibold'); b.classList.add('text-gray-500'); });
    document.getElementById(id).classList.remove('hidden');
    document.getElementById('btn-' + id).classList.add('bg-white','shadow-sm','text-primary','font-semibold');
    document.getElementById('btn-' + id).classList.remove('text-gray-500');
}
switchTab('tab-diri');
</script>
@endpush

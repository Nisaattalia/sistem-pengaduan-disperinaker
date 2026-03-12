<div style="max-width:700px; margin:40px auto; font-family:Arial, sans-serif;">

    <h2 style="text-align:center; margin-bottom:25px; color:#1e3a8a;">
        Form Pengaduan
    </h2>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div style="padding:12px; background:#d1fae5; color:#065f46; border-radius:6px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error validasi --}}
    @if ($errors->any())
        <div style="padding:12px; background:#fee2e2; color:#991b1b; border-radius:6px; margin-bottom:20px;">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data" 
          style="background:#ffffff; padding:25px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.08);">

        @csrf

        {{-- Nama --}}
        <div style="margin-bottom:18px;">
            <label style="display:block; margin-bottom:6px; font-weight:bold;">Nama</label>
            <input type="text" name="nama" value="{{ old('nama') }}"
                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
        </div>

        {{-- Alamat --}}
        <div style="margin-bottom:18px;">
            <label style="display:block; margin-bottom:6px; font-weight:bold;">Alamat</label>
            <textarea name="alamat"
                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;"
                rows="3">{{ old('alamat') }}</textarea>
        </div>

        {{-- Jenis Kelamin --}}
        <div style="margin-bottom:18px;">
            <label style="display:block; margin-bottom:6px; font-weight:bold;">Jenis Kelamin</label>
            <select name="jenis_kelamin"
                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        {{-- No HP --}}
        <div style="margin-bottom:18px;">
            <label style="display:block; margin-bottom:6px; font-weight:bold;">No Telp</label>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                placeholder="Contoh: 08123456789"
                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
        </div>

        {{-- Perusahaan --}}
        <div style="margin-bottom:18px;">
            <label style="display:block; margin-bottom:6px; font-weight:bold;">Perusahaan</label>
            <input type="text" name="perusahaan" value="{{ old('perusahaan') }}"
                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
        </div>

        {{-- Isi Pengaduan --}}
        <div style="margin-bottom:18px;">
            <label style="display:block; margin-bottom:6px; font-weight:bold;">Isi Pengaduan</label>
            <textarea name="isi_pengaduan"
                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;"
                rows="4">{{ old('isi_pengaduan') }}</textarea>
        </div>

        {{-- Bukti --}}
        <div style="margin-bottom:20px;">
            <label style="display:block; margin-bottom:6px; font-weight:bold;">Upload Bukti</label>
            <input type="file" name="bukti"
                style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px; background:#f9fafb;">
        </div>

        {{-- Buttons --}}
<div style="display:flex; gap:12px; justify-content:center;">

    <a href="{{ route('dashboard') }}"
       style="background:#f3f4f6; color:#374151; padding:10px 25px; border:1px solid #e5e7eb; border-radius:6px; cursor:pointer; font-weight:600; font-size:14px; text-decoration:none; display:inline-flex; align-items:center;">
        Kembali
    </a>

    <button type="submit"
       style="background:#1e3a8a; color:white; padding:10px 25px; border:1px solid #1e3a8a; border-radius:6px; cursor:pointer; font-weight:600; font-size:14px;">
        Kirim Pengaduan
    </button>

</div>

    </form>
</div>
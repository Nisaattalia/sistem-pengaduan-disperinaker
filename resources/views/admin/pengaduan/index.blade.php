<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Data Pengaduan
                </h2>
                <p class="text-sm text-gray-500 mt-1">Daftar seluruh pengaduan yang masuk</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.dashboard') }}" 
                   class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-sm font-medium transition">
                    ← Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Alert Sukses --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow overflow-hidden border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alamat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">JK</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No HP</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Perusahaan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Isi Pengaduan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bukti</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($data as $row)
                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        {{ $row->nama }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $row->alamat }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $row->jenis_kelamin }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $row->no_hp }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $row->perusahaan }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $row->isi_pengaduan }}
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        @if($row->bukti)
                                            <a href="{{ asset('uploads/'.$row->bukti) }}" 
                                               target="_blank"
                                               class="text-blue-600 hover:text-blue-900">
                                                📎 Lihat
                                            </a>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="px-6 py-4 text-sm">

                                        {{-- Badge Status --}}
                                        @if($row->status == 'menunggu_verifikasi')
                                            <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">
                                                🟡 Menunggu Verifikasi
                                            </span>
                                        @elseif($row->status == 'ditindaklanjuti')
                                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">
                                                🟢 Ditindaklanjuti
                                            </span>
                                        @else
                                        @endif

                                        {{-- Dropdown Ubah Status --}}
                                        <form action="{{ route('pengaduan.updateStatus',$row->id) }}" method="POST" class="mt-2">
                                            @csrf
                                            @method('PATCH')

                                            <select name="status" onchange="this.form.submit()"
                                                class="border rounded px-2 py-1 text-xs">

                                                <option value="menunggu_verifikasi"
                                                {{ $row->status == 'menunggu_verifikasi' ? 'selected' : '' }}>
                                                    Menunggu Verifikasi
                                                </option>

                                                <option value="ditindaklanjuti"
                                                {{ $row->status == 'ditindaklanjuti' ? 'selected' : '' }}>
                                                    Ditindaklanjuti
                                                </option>

                                            </select>
                                        </form>

                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-6 text-gray-500">
                                        Belum ada data pengaduan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
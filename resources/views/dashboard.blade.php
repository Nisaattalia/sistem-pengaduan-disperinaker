<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-base text-gray-700 leading-tight">
                Dashboard Pengguna
            </h2>
            <a href="{{ url('/') }}"
               class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-500 hover:text-gray-700 bg-white border border-gray-200 hover:border-gray-300 px-3 py-1.5 rounded-lg transition-all duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Beranda
            </a>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');

        .dash * { font-family: 'Inter', sans-serif; }

        .main-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
            overflow: hidden;
        }

        .tbl-head th {
            background: #f3f4f6;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #4b5563;
            padding: 12px 20px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        .tbl-row td {
            padding: 14px 20px;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
            font-size: 14px;
            color: #1f2937;
        }

        .tbl-row:last-child td { border-bottom: none; }
        .tbl-row:hover td { background: #f9fafb; }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
        }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .badge-green  { background: #d1fae5; color: #065f46; }
        .badge-red    { background: #fee2e2; color: #991b1b; }

        .dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .dot-yellow { background: #d97706; }
        .dot-green  { background: #059669; }
        .dot-red    { background: #dc2626; }

        .complaint-text {
            font-size: 14px;
            color: #1f2937;
            line-height: 1.5;
            max-width: 400px;
            margin: 0;
        }

        .empty-state {
            padding: 64px 20px;
            text-align: center;
        }
        .empty-state p { color: #9ca3af; font-size: 14px; margin-top: 8px; }
        .empty-icon {
            width: 44px; height: 44px;
            background: #f3f4f6;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 12px;
        }
    </style>

    <div class="dash py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="main-card">

                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-widest">Status Pengaduan</h3>
                    <span class="text-xs font-medium text-gray-400">
                        {{ $data->count() }} data
                    </span>
                </div>

                {{-- Table --}}
                <table class="min-w-full">
                    <thead class="tbl-head">
                        <tr>
                            <th style="width:48px;">No</th>
                            <th style="width:180px;">Perusahaan</th>
                            <th>Isi Pengaduan</th>
                            <th style="width:200px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $row)
                        <tr class="tbl-row">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->perusahaan }}</td>
                            <td><p class="complaint-text">{{ $row->isi_pengaduan }}</p></td>
                            <td>
                                @if($row->status == 'menunggu_verifikasi' || $row->status == 'menunggu')
                                    <span class="badge badge-yellow">
                                        <span class="dot dot-yellow"></span>
                                        Menunggu Verifikasi
                                    </span>
                                @elseif($row->status == 'ditindaklanjuti')
                                    <span class="badge badge-green">
                                        <span class="dot dot-green"></span>
                                        Ditindaklanjuti
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <p class="font-medium text-gray-500 text-sm">Belum ada pengaduan</p>
                                    <p>Pengaduan yang Anda kirimkan akan muncul di sini</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

</x-app-layout>
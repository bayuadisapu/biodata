@extends('layouts.app')

@section('title', 'Daftar Biodata')
@section('header', 'Kelola Biodata')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h3 class="text-2xl font-bold text-slate-800 tracking-tight">Daftar Biodata</h3>
            <p class="text-slate-500 mt-1 text-sm">Kelola semua data biodata yang terdaftar di dalam sistem.</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('export.csv') }}" class="group inline-flex items-center justify-center bg-emerald-50 text-emerald-600 border border-emerald-200 hover:bg-emerald-600 hover:text-white px-6 py-3 rounded-xl font-medium transition-all shadow-sm text-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export CSV
            </a>
            @if(auth()->check())
            <a href="{{ route('biodata.create') }}" class="group inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-medium transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/40 text-sm">
                <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Tambah Biodata Baru
            </a>
            @endif
        </div>
    </div>

    <div class="bg-white/80 backdrop-blur-xl shadow-sm border border-slate-200/60 rounded-2xl overflow-hidden relative">
        <!-- Optional top gradient line -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-indigo-500 to-purple-500"></div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/50 border-b border-slate-200/80">
                    <tr>
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Nama Lengkap</th>
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Jenis Kelamin</th>
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Tempat, Tanggal Lahir</th>
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/80 text-sm">
                    @forelse($biodatas as $p)
                    <tr class="hover:bg-indigo-50/30 transition-colors group">
                        <td class="px-8 py-5">
                            <div class="flex items-center">
                                <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold mr-3 border border-indigo-200">
                                    {{ strtoupper(substr($p->nama_lengkap, 0, 1)) }}
                                </div>
                                <span class="font-bold text-slate-800 group-hover:text-indigo-700 transition-colors">{{ $p->nama_lengkap }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            @if(strtolower($p->jenis_kelamin) === 'laki-laki' || strtolower($p->jenis_kelamin) === 'pria')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ $p->jenis_kelamin }}
                                </span>
                            @elseif(strtolower($p->jenis_kelamin) === 'perempuan' || strtolower($p->jenis_kelamin) === 'wanita')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-pink-50 text-pink-700 border border-pink-200">
                                    {{ $p->jenis_kelamin }}
                                </span>
                            @else
                                <span class="text-slate-500 italic">{{ $p->jenis_kelamin ?? '-' }}</span>
                            @endif
                        </td>
                        <td class="px-8 py-5 text-slate-600">{{ $p->tempat_lahir }}, {{ \Carbon\Carbon::parse($p->tanggal_lahir)->translatedFormat('d F Y') }}</td>
                        <td class="px-8 py-5 text-right space-x-3">
                            <a href="{{ route('biodata.show', $p->id) }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-semibold text-sm transition-colors">
                                Lihat CV
                            </a>
                            
                            @if(auth()->check() && (auth()->user()->role === 'admin' || $p->user_id === auth()->id()))
                            <span class="text-slate-300">|</span>
                            <a href="{{ route('biodata.edit', $p->id) }}" class="inline-flex items-center text-amber-500 hover:text-amber-600 font-semibold text-sm transition-colors">
                                Edit
                            </a>
                            <span class="text-slate-300">|</span>
                            <form action="{{ route('biodata.destroy', $p->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center text-rose-500 hover:text-rose-700 font-semibold text-sm transition-colors">Hapus</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-16 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                </div>
                                <p class="text-slate-600 font-medium text-lg">Belum ada data biodata</p>
                                <p class="text-slate-500 mt-1">Silakan klik tombol "Tambah Biodata Baru" di kanan atas.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

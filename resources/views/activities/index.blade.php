@extends('layouts.app')

@section('title', 'Log Aktifitas Login')
@section('header', 'Riwayat Akses')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h3 class="text-2xl font-bold text-slate-800 tracking-tight">Aktifitas Login</h3>
            <p class="text-slate-500 mt-1 text-sm">Pantau riwayat login dan status keamanan akses sistem Anda.</p>
        </div>
    </div>

    <div class="bg-white/80 backdrop-blur-xl shadow-sm border border-slate-200/60 rounded-2xl overflow-hidden relative">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-cyan-500 to-blue-500"></div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/50 border-b border-slate-200/80">
                    <tr>
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Pengguna</th>
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Waktu</th>
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest">IP Address</th>
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Perangkat / Browser</th>
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/80 text-sm">
                    @forelse($activities as $log)
                    <tr class="hover:bg-blue-50/30 transition-colors group">
                        <td class="px-8 py-5">
                            <div class="flex items-center">
                                @if($log->user)
                                <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold mr-3 border border-blue-200 shadow-sm">
                                    {{ strtoupper(substr($log->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <span class="font-bold text-slate-800 block">{{ $log->user->name }}</span>
                                    <span class="text-xs text-slate-500 block">{{ $log->email }}</span>
                                </div>
                                @else
                                <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold mr-3 border border-slate-200 shadow-sm">
                                    ?
                                </div>
                                <div>
                                    <span class="font-bold text-slate-600 block italic">Tidak Diketahui</span>
                                    <span class="text-xs text-slate-500 block">{{ $log->email }}</span>
                                </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-8 py-5 text-slate-600">
                            {{ $log->created_at->translatedFormat('d M Y, H:i') }}
                        </td>
                        <td class="px-8 py-5 text-slate-600 font-mono text-xs">
                            {{ $log->ip_address }}
                        </td>
                        <td class="px-8 py-5 text-slate-500 text-xs max-w-xs truncate" title="{{ $log->user_agent }}">
                            {{ Str::limit($log->user_agent, 40) }}
                        </td>
                        <td class="px-8 py-5">
                            @if($log->status === 'success')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Berhasil
                                </span>
                            @elseif($log->status === 'locked_out')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-orange-50 text-orange-700 border border-orange-200">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    Terkunci
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    Gagal
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-16 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <p class="text-slate-600 font-medium text-lg">Belum ada riwayat aktivitas</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($activities->hasPages())
        <div class="px-8 py-5 border-t border-slate-200/80 bg-slate-50/30">
            {{ $activities->links() }}
        </div>
        @endif
    </div>
@endsection

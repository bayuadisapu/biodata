@extends('layouts.app')

@section('title', 'Detail Pesan')
@section('header', 'Detail Pesan')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6 flex justify-between items-center">
            <a href="{{ route('messages.index') }}" class="flex items-center text-sm font-bold text-slate-500 hover:text-indigo-600 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Kotak Masuk
            </a>
            
            <form action="{{ route('messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="flex items-center px-5 py-2.5 bg-rose-50 text-rose-600 font-bold rounded-xl hover:bg-rose-600 hover:text-white transition-all text-sm shadow-sm border border-rose-100">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Hapus Pesan
                </button>
            </form>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-200/60 overflow-hidden">
            <!-- Header -->
            <div class="px-10 py-8 bg-slate-50/50 border-b border-slate-100">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center">
                        <div class="w-14 h-14 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-bold text-xl shadow-lg shadow-indigo-500/20 mr-4">
                            {{ strtoupper(substr($message->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800">{{ $message->user->name }}</h3>
                            <p class="text-slate-500 text-sm">{{ $message->user->email }} • <span class="font-bold text-indigo-500">{{ $message->user->role }}</span></p>
                        </div>
                    </div>
                    <div class="text-left md:text-right">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Diterima Pada</p>
                        <p class="text-slate-700 font-medium">{{ $message->created_at->translatedFormat('d F Y, H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-10">
                <div class="mb-10">
                    <p class="text-xs font-bold text-indigo-500 uppercase tracking-widest mb-3">Subjek Pesan</p>
                    <h4 class="text-2xl font-black text-slate-800 leading-tight">{{ $message->subject }}</h4>
                </div>

                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Isi Pesan</p>
                    <div class="bg-slate-50 p-8 rounded-3xl border border-slate-100 text-slate-700 leading-relaxed text-lg">
                        {{ $message->message }}
                    </div>
                </div>
            </div>

            <!-- Footer / Action -->
            <div class="px-10 py-8 bg-slate-50/50 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center text-slate-500 text-sm">
                    <svg class="w-5 h-5 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    Pesan ini dikirim melalui sistem NexBioData secara aman.
                </div>
                <a href="mailto:{{ $message->user->email }}" class="px-8 py-3.5 bg-indigo-600 text-white font-bold rounded-2xl shadow-lg shadow-indigo-500/25 hover:bg-indigo-700 transition-all active:scale-95 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    Balas via Email
                </a>
            </div>
        </div>
    </div>
@endsection

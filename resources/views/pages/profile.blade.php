@extends('layouts.app')

@section('title', 'Pengaturan Profil')
@section('header', 'Pengaturan Profil')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="h-32 bg-gradient-to-r from-indigo-600 to-purple-600 relative">
                <div class="absolute -bottom-12 left-8">
                    <div class="w-24 h-24 rounded-3xl bg-white p-1 shadow-lg">
                        <div class="w-full h-full rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="pt-16 pb-10 px-8">
                <div class="flex justify-between items-start mb-10">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-800">{{ $user->name }}</h3>
                        <p class="text-slate-500">{{ $user->email }} • <span class="uppercase font-bold text-blue-600 text-xs">{{ $user->role }}</span></p>
                    </div>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-600 ml-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-5 py-3 bg-white border border-slate-200 rounded-2xl text-slate-700 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            @error('name') <p class="text-xs text-rose-500 ml-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-600 ml-1">Alamat Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-5 py-3 bg-white border border-slate-200 rounded-2xl text-slate-700 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            @error('email') <p class="text-xs text-rose-500 ml-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <hr class="border-slate-100 my-8">

                    <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                        <h4 class="font-bold text-slate-700 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            Ganti Kata Sandi
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-600 ml-1">Kata Sandi Baru</label>
                                <input type="password" name="password" placeholder="Kosongkan jika tidak diganti" class="w-full px-5 py-3 bg-white border border-slate-200 rounded-2xl text-slate-700 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                                @error('password') <p class="text-xs text-rose-500 ml-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-600 ml-1">Konfirmasi Kata Sandi</label>
                                <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi baru" class="w-full px-5 py-3 bg-white border border-slate-200 rounded-2xl text-slate-700 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" class="px-10 py-4 bg-indigo-600 text-white font-bold rounded-2xl shadow-lg shadow-indigo-500/25 hover:bg-indigo-700 transition-all active:scale-95 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Pusat Bantuan')
@section('header', 'Pusat Bantuan')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h3 class="text-2xl font-bold text-slate-800 tracking-tight">Panduan Penggunaan Sistem</h3>
            <p class="text-slate-500 mt-1">Temukan jawaban untuk pertanyaan umum mengenai penggunaan aplikasi NexBioData.</p>
        </div>

        <div class="space-y-4">
            <!-- FAQ 1 -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
                <button class="w-full px-8 py-5 text-left flex justify-between items-center hover:bg-slate-50 transition-colors group">
                    <span class="font-bold text-slate-700">Bagaimana cara mencari data biodata?</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="px-8 pb-5 text-slate-600 text-sm leading-relaxed">
                    Anda dapat masuk ke menu <strong>Kelola Biodata</strong>, lalu gunakan kolom pencarian yang tersedia di atas tabel. Anda bisa mencari berdasarkan Nama, NIK, atau Alamat.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
                <button class="w-full px-8 py-5 text-left flex justify-between items-center hover:bg-slate-50 transition-colors group">
                    <span class="font-bold text-slate-700">Mengapa saya tidak bisa menambah atau mengubah data?</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="px-8 pb-5 text-slate-600 text-sm leading-relaxed">
                    Sesuai dengan kebijakan sistem, akun dengan role <strong>User</strong> hanya memiliki hak akses baca (Read-Only). Jika Anda memerlukan perubahan data, silakan hubungi Administrator melalui menu Kontak Admin.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
                <button class="w-full px-8 py-5 text-left flex justify-between items-center hover:bg-slate-50 transition-colors group">
                    <span class="font-bold text-slate-700">Apa arti status "Aktif" pada akun saya?</span>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="px-8 pb-5 text-slate-600 text-sm leading-relaxed">
                    Status Aktif menandakan bahwa akun Anda memiliki izin untuk mengakses dashboard. Jika administrator menonaktifkan akun Anda, Anda tidak akan bisa melakukan login sampai status diaktifkan kembali.
                </div>
            </div>
        </div>

        <div class="mt-12 bg-blue-600 rounded-3xl p-8 text-white flex flex-col md:flex-row items-center justify-between shadow-xl shadow-blue-500/20">
            <div class="mb-6 md:mb-0 text-center md:text-left">
                <h4 class="text-xl font-bold mb-1">Masih butuh bantuan?</h4>
                <p class="text-blue-100 opacity-80">Tim support kami siap membantu kendala teknis Anda.</p>
            </div>
            <a href="{{ route('contact') }}" class="px-8 py-4 bg-white text-blue-600 font-bold rounded-2xl shadow-lg hover:bg-blue-50 transition-all active:scale-95">
                Hubungi Support
            </a>
        </div>
    </div>
@endsection

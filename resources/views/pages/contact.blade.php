@extends('layouts.app')

@section('title', 'Kontak Admin')
@section('header', 'Kontak Administrator')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Info Side -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-200/60 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-500/5 rounded-bl-full"></div>
                    <h3 class="text-xl font-bold text-slate-800 mb-4">Hubungi Kami</h3>
                    <p class="text-slate-500 text-sm leading-relaxed mb-8">
                        Gunakan saluran komunikasi di bawah ini untuk melaporkan kesalahan data atau meminta bantuan akses.
                    </p>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center mr-4 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Email Support</p>
                                <p class="text-slate-700 font-medium">admin@nexbiodata.com</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center mr-4 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">WhatsApp</p>
                                <p class="text-slate-700 font-medium">+62 812-3456-7890</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-500 flex items-center justify-center mr-4 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kantor Pusat</p>
                                <p class="text-slate-700 font-medium">Jakarta, Indonesia</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Side -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-200/60 h-full">
                    <h3 class="text-xl font-bold text-slate-800 mb-6">Kirim Pesan Langsung</h3>
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-600 ml-1">Nama Lengkap</label>
                                <input type="text" value="{{ auth()->user()->name }}" readonly class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-500 focus:outline-none cursor-not-allowed">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-600 ml-1">Subjek</label>
                                <select name="subject" required class="w-full px-5 py-3.5 bg-white border border-slate-200 rounded-2xl text-slate-700 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                                    <option value="Kesalahan Data">Kesalahan Data</option>
                                    <option value="Masalah Login">Masalah Login</option>
                                    <option value="Permintaan Hak Akses">Permintaan Hak Akses</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-600 ml-1">Pesan Anda</label>
                            <textarea name="message" rows="4" required placeholder="Jelaskan detail kendala Anda di sini..." class="w-full px-5 py-3.5 bg-white border border-slate-200 rounded-2xl text-slate-700 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none resize-none"></textarea>
                        </div>
                        <button type="submit" class="w-full py-4 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition-all active:scale-[0.98] flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

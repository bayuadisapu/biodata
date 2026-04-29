@extends('layouts.app')

@section('title', 'Dashboard - Admin')
@section('header', 'Dashboard Utama')

@section('content')
    <div class="mb-8 bg-white/80 backdrop-blur-xl rounded-2xl shadow-sm border border-slate-200/60 p-8 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
        <h3 class="text-3xl font-extrabold text-slate-800 tracking-tight">Selamat Datang, {{ auth()->user()->name }}!</h3>
        <p class="text-slate-500 mt-2 text-lg">Anda login sebagai <span class="font-bold text-blue-600 uppercase">{{ auth()->user()->role }}</span>. Berikut ringkasan aktifitas sistem Anda.</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
        <!-- Card 1 -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Biodata</p>
                    <p class="text-4xl font-black text-slate-800">{{ $totalBiodata }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-blue-50 text-blue-500 group-hover:bg-blue-500 group-hover:text-white transition-colors duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
            </div>
        </div>

        @if(auth()->user()->role === 'admin')
        <!-- Card 2 -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Admin</p>
                    <p class="text-4xl font-black text-slate-800">{{ $totalAdmin }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-indigo-50 text-indigo-500 group-hover:bg-indigo-500 group-hover:text-white transition-colors duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Pengguna</p>
                    <p class="text-4xl font-black text-slate-800">{{ $totalUser }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-emerald-50 text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white transition-colors duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
            </div>
        </div>
        @else
        <div class="md:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200/60 p-8 flex items-center justify-between group">
            <div>
                <h4 class="text-2xl font-bold text-slate-800 mb-2">Panduan Pengguna</h4>
                <p class="text-slate-500 max-w-sm leading-relaxed">Selamat datang di sistem manajemen biodata. Gunakan menu navigasi untuk mencari dan melihat detail informasi yang tersedia.</p>
            </div>
            <div class="p-6 rounded-2xl bg-slate-50 text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-500 transition-colors duration-500">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-10">
        <!-- Gender Chart -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-8">
            <h4 class="font-bold text-slate-700 mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Sebaran Jenis Kelamin
            </h4>
            <div class="h-64">
                <canvas id="genderChart"></canvas>
            </div>
        </div>

        <!-- Religion Chart -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-8">
            <h4 class="font-bold text-slate-700 mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                Sebaran Agama
            </h4>
            <div class="h-64">
                <canvas id="religionChart"></canvas>
            </div>
        </div>
    </div>

        <!-- Trend Chart -->
        <div class="md:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200/60 p-8">
            <h4 class="font-bold text-slate-700 mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                Tren Penambahan Biodata (6 Bulan Terakhir)
            </h4>
            <div class="h-80">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50">
                <h4 class="font-bold text-slate-700 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Aksi Cepat & Info Hak Akses
                </h4>
            </div>
            <div class="p-8">
                @if(auth()->user()->role === 'admin')
                <div class="p-6 bg-blue-50 border border-blue-100 rounded-2xl mb-6">
                    <h5 class="font-bold text-blue-800 mb-2">Status: Administrator</h5>
                    <p class="text-sm text-blue-600 leading-relaxed">Anda memiliki kendali penuh atas sistem ini. Anda dapat melakukan operasi CRUD pada seluruh data biodata serta memantau seluruh log aktifitas sistem.</p>
                </div>
                <div class="space-y-3">
                    <a href="{{ route('biodata.create') }}" class="flex items-center p-4 bg-white border border-slate-200 rounded-xl hover:border-blue-400 hover:shadow-md transition-all group">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center mr-4 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        </div>
                        <span class="font-bold text-slate-700">Tambah Biodata Baru</span>
                    </a>
                    <a href="{{ route('activities.index') }}" class="flex items-center p-4 bg-white border border-slate-200 rounded-xl hover:border-indigo-400 hover:shadow-md transition-all group">
                        <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center mr-4 group-hover:bg-indigo-500 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                        <span class="font-bold text-slate-700">Lihat Semua Log Aktifitas</span>
                    </a>
                </div>
                @else
                <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl mb-6">
                    <h5 class="font-bold text-slate-800 mb-2">Status: Pengguna Terbatas</h5>
                    <p class="text-sm text-slate-600 leading-relaxed">Hak akses Anda terbatas pada penampilan data. Anda dapat mencari dan melihat rincian biodata namun tidak dapat melakukan perubahan data.</p>
                </div>
                <a href="{{ route('biodata.index') }}" class="flex items-center p-4 bg-white border border-slate-200 rounded-xl hover:border-blue-400 hover:shadow-md transition-all group">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center mr-4 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                    <span class="font-bold text-slate-700">Telusuri Daftar Biodata</span>
                </a>
                @endif
            </div>
        </div>

        @if(auth()->user()->role === 'admin')
        <!-- Recent Activity -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                <h4 class="font-bold text-slate-700 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Log Aktifitas Terakhir
                </h4>
                <a href="{{ route('activities.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Lihat Semua</a>
            </div>
            <div class="p-8">
                <div class="space-y-6">
                    @forelse($recentActivities as $activity)
                    <div class="flex items-start">
                        <div class="mt-1 w-2 h-2 rounded-full {{ $activity->status === 'success' ? 'bg-emerald-500' : 'bg-rose-500' }} mr-4"></div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start mb-1">
                                <span class="font-bold text-slate-800 text-sm">
                                    {{ $activity->status === 'success' ? 'Login Berhasil' : 'Percobaan Login Gagal' }}
                                </span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase">{{ $activity->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs text-slate-500">{{ $activity->ip_address }} • {{ Str::limit($activity->user_agent, 40) }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-slate-500 py-4 italic">Belum ada aktifitas baru.</p>
                    @endforelse
                </div>
            </div>
        </div>
        @else
        <!-- Alternative Info for User -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden p-8 flex flex-col items-center justify-center text-center">
            <div class="w-20 h-20 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center mb-6">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <h4 class="text-xl font-bold text-slate-800 mb-2">Informasi Terkini</h4>
            <p class="text-slate-500 max-w-xs">Data biodata diperbarui secara berkala oleh administrator. Pastikan Anda memeriksa data terbaru melalui menu Kelola Biodata.</p>
        </div>
        @endif
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Gender Chart
        const genderCtx = document.getElementById('genderChart').getContext('2d');
        new Chart(genderCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($genderData->pluck('jenis_kelamin')) !!},
                datasets: [{
                    data: {!! json_encode($genderData->pluck('total')) !!},
                    backgroundColor: ['#6366f1', '#ec4899', '#10b981', '#f59e0b'],
                    borderWidth: 0,
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: { size: 12, weight: 'bold' }
                        }
                    }
                },
                cutout: '70%'
            }
        });

        // Religion Chart
        const religionCtx = document.getElementById('religionChart').getContext('2d');
        new Chart(religionCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($religionData->pluck('agama')) !!},
                datasets: [{
                    label: 'Total',
                    data: {!! json_encode($religionData->pluck('total')) !!},
                    backgroundColor: 'rgba(99, 102, 241, 0.8)',
                    borderRadius: 8,
                    hoverBackgroundColor: '#6366f1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { display: false },
                        ticks: { font: { weight: 'bold' } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { weight: 'bold' } }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });

        // Trend Chart
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        const gradient = trendCtx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.2)');
        gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyTrend->pluck('month')) !!},
                datasets: [{
                    label: 'Total Biodata',
                    data: {!! json_encode($monthlyTrend->pluck('total')) !!},
                    borderColor: '#6366f1',
                    borderWidth: 4,
                    fill: true,
                    backgroundColor: gradient,
                    tension: 0.4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#6366f1',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { font: { weight: 'bold' } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { weight: 'bold' } }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endpush

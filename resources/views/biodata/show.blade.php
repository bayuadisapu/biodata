<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV: {{ $biodatum->nama_lengkap }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen py-10 antialiased selection:bg-indigo-500 selection:text-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-4">
            <a href="{{ route('biodata.index') }}" class="text-sm text-slate-500 hover:text-slate-800">&larr; Kembali ke Daftar</a>
        </div>

        <!-- Header Section -->
        <div class="relative w-full rounded-2xl overflow-hidden mb-12 shadow-sm bg-white pb-6">
            <!-- Background -->
            <div class="h-48 w-full bg-slate-200">
                @if($biodatum->foto_background)
                    <img src="{{ $biodatum->foto_background }}" class="w-full h-full object-cover" alt="Background">
                @else
                    <div class="w-full h-full bg-gradient-to-r from-indigo-500 to-pink-500"></div>
                @endif
            </div>

            <!-- Avatar & Info -->
            <div class="px-8 -mt-16 flex flex-col sm:flex-row items-center sm:items-end gap-6 text-center sm:text-left">
                <div class="w-32 h-32 rounded-full border-4 border-white overflow-hidden bg-white shadow-md rounded-full flex-shrink-0">
                    @if($biodatum->foto_profil)
                        <img src="{{ $biodatum->foto_profil }}" class="w-full h-full object-cover" alt="Foto Profil">
                    @else
                        <div class="w-full h-full bg-indigo-100 text-indigo-500 flex items-center justify-center text-4xl font-bold">
                            {{ substr($biodatum->nama_lengkap, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div class="mb-2">
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $biodatum->nama_lengkap }}</h1>
                    <p class="text-lg text-slate-500">{{ $biodatum->kewarganegaraan ?? 'Indonesia' }}</p>
                </div>
            </div>
        </div>

        <div class="space-y-10">

            <!-- 1. Data Pribadi -->
            <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl overflow-hidden transition-all duration-300 hover:shadow-md">
                <div class="bg-indigo-50 px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                    <h2 class="text-lg font-bold text-indigo-900 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-indigo-500"></span> 1. Data Pribadi
                    </h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <tbody class="divide-y divide-slate-100">
                            <tr class="hover:bg-slate-50">
                                <th class="w-1/3 px-6 py-4 text-sm font-semibold text-slate-600">Nama Lengkap</th>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $biodatum->nama_lengkap }}</td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <th class="px-6 py-4 text-sm font-semibold text-slate-600">Tempat, Tanggal Lahir</th>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $biodatum->tempat_lahir }}, {{ $biodatum->tanggal_lahir }}</td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <th class="px-6 py-4 text-sm font-semibold text-slate-600">Jenis Kelamin</th>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $biodatum->jenis_kelamin }}</td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <th class="px-6 py-4 text-sm font-semibold text-slate-600">Agama</th>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $biodatum->agama }}</td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <th class="px-6 py-4 text-sm font-semibold text-slate-600">Kewarganegaraan</th>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $biodatum->kewarganegaraan }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 2. Pendidikan Formal -->
            @if($biodatum->pendidikan_formal)
            <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl overflow-hidden transition-all duration-300 hover:shadow-md">
                <div class="bg-indigo-50 px-6 py-4 border-b border-slate-200">
                    <h2 class="text-lg font-bold text-indigo-900 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-indigo-500"></span> 2. Pendidikan Formal
                    </h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tingkat</th>
                                <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Institusi</th>
                                <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Jurusan</th>
                                <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tahun Lulus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($biodatum->pendidikan_formal as $edu)
                            @if(isset($edu['institusi']) && $edu['institusi'] != '')
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-medium text-slate-800">{{ $edu['tingkat'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $edu['institusi'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $edu['jurusan'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $edu['tahun'] ?? '-' }}</td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- 3. Kontak Darurat -->
            @if($biodatum->kontak_darurat)
            <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl overflow-hidden transition-all duration-300 hover:shadow-md">
                <div class="bg-indigo-50 px-6 py-4 border-b border-slate-200">
                    <h2 class="text-lg font-bold text-indigo-900 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-indigo-500"></span> 3. Kontak Darurat
                    </h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Kontak</th>
                                <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Hubungan</th>
                                <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">No. Telepon</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($biodatum->kontak_darurat as $kontak)
                            @if(isset($kontak['nama']) && $kontak['nama'] != '')
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-medium text-slate-800">{{ $kontak['nama'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $kontak['hubungan'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $kontak['telepon'] ?? '-' }}</td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- 4. Prestasi -->
            @if($biodatum->prestasi)
            <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl overflow-hidden transition-all duration-300 hover:shadow-md">
                <div class="bg-indigo-50 px-6 py-4 border-b border-slate-200">
                    <h2 class="text-lg font-bold text-indigo-900 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-indigo-500"></span> 4. Prestasi
                    </h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Penghargaan/Prestasi</th>
                                <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Institusi/Penyelenggara</th>
                                <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tahun</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($biodatum->prestasi as $pres)
                            @if(isset($pres['nama']) && $pres['nama'] != '')
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-medium text-slate-800">{{ $pres['nama'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $pres['institusi'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $pres['tahun'] ?? '-' }}</td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- 5. Sosial Media -->
            @if($biodatum->sosial_media)
            <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl overflow-hidden transition-all duration-300 hover:shadow-md">
                <div class="bg-indigo-50 px-6 py-4 border-b border-slate-200">
                    <h2 class="text-lg font-bold text-indigo-900 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-indigo-500"></span> 5. Sosial Media
                    </h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Platform</th>
                                <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Username/Link</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($biodatum->sosial_media as $sosmed)
                            @if(isset($sosmed['platform']) && $sosmed['platform'] != '')
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-medium text-slate-800">{{ $sosmed['platform'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-blue-600 hover:underline">
                                    <a href="{{ Str::startsWith($sosmed['username'], ['http://', 'https://']) ? $sosmed['username'] : '#' }}" target="_blank">
                                        {{ $sosmed['username'] ?? '-' }}
                                    </a>
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

    </div>
</body>
</html>

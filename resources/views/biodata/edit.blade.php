<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Biodata</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen py-10 selection:bg-indigo-500 selection:text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Edit Biodata</h1>
                <p class="text-slate-500 mt-2">Perbarui informasi pada form di bawah ini.</p>
            </div>
            <a href="{{ route('biodata.index') }}" class="text-slate-500 hover:text-slate-800 font-medium">&larr; Kembali</a>
        </div>

        @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 p-4 rounded-xl mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('biodata.update', $biodatum->id) }}" method="POST" enctype="multipart/form-data" class="space-y-10" x-data="{
            pendidikan_formal: {{ count($biodatum->pendidikan_formal ?? []) > 0 ? json_encode($biodatum->pendidikan_formal) : "[{tingkat: '', institusi: '', jurusan: '', tahun: ''}]" }},
            kontak_darurat: {{ count($biodatum->kontak_darurat ?? []) > 0 ? json_encode($biodatum->kontak_darurat) : "[{nama: '', hubungan: '', telepon: ''}]" }},
            prestasi: {{ count($biodatum->prestasi ?? []) > 0 ? json_encode($biodatum->prestasi) : "[{nama: '', institusi: '', tahun: ''}]" }},
            sosial_media: {{ count($biodatum->sosial_media ?? []) > 0 ? json_encode($biodatum->sosial_media) : "[{platform: '', username: ''}]" }}
        }">
            @csrf
            @method('PUT')
            
            <!-- 1. DATA PRIBADI -->
            <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl overflow-hidden p-6 sm:p-8">
                <h2 class="text-xl font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-indigo-500"></span> 1. Data Pribadi
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Foto Profil (Biarkan kosong jika tidak diganti)</label>
                        @if($biodatum->foto_profil)
                        <div class="mb-3">
                            <img src="{{ $biodatum->foto_profil }}" alt="Foto Profil" class="w-16 h-16 rounded-full object-cover border">
                        </div>
                        @endif
                        <input type="file" name="foto_profil" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition border border-slate-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Foto Background (Biarkan kosong jika tidak diganti)</label>
                        @if($biodatum->foto_background)
                        <div class="mb-3">
                            <img src="{{ $biodatum->foto_background }}" alt="Foto Background" class="w-32 h-16 rounded-lg object-cover border">
                        </div>
                        @endif
                        <input type="file" name="foto_background" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition border border-slate-300 rounded-lg">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $biodatum->nama_lengkap) }}" required class="w-full rounded-lg border-slate-300 border px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $biodatum->tempat_lahir) }}" class="w-full rounded-lg border-slate-300 border px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $biodatum->tanggal_lahir) }}" class="w-full rounded-lg border-slate-300 border px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full rounded-lg border-slate-300 border px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                            <option value="">Pilih...</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin', $biodatum->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $biodatum->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Agama</label>
                        <input type="text" name="agama" value="{{ old('agama', $biodatum->agama) }}" class="w-full rounded-lg border-slate-300 border px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Kewarganegaraan</label>
                        <input type="text" name="kewarganegaraan" value="{{ old('kewarganegaraan', $biodatum->kewarganegaraan) ?? 'Indonesia' }}" class="w-full rounded-lg border-slate-300 border px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                    </div>
                </div>
            </div>

            <!-- 2. PENDIDIKAN FORMAL (Dinamic AlpineJS array) -->
            <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl overflow-hidden p-6 sm:p-8">
                <h2 class="text-xl font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-indigo-500"></span> 2. Pendidikan Formal
                    </div>
                    <button type="button" @click="pendidikan_formal.push({tingkat: '', institusi: '', jurusan: '', tahun: ''})" class="text-sm bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded hover:bg-indigo-100 font-medium">+ Tambah</button>
                </h2>
                
                <div class="space-y-4">
                    <template x-for="(item, index) in pendidikan_formal" :key="index">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 border border-slate-100 bg-slate-50 rounded-lg relative group">
                            <button type="button" @click="pendidikan_formal.splice(index, 1)" class="absolute top-2 right-2 text-rose-500 opacity-0 group-hover:opacity-100 transition-opacity p-1">X</button>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Tingkat (SD/SMP/SMA/S1)</label>
                                <input type="text" :name="`pendidikan_formal[${index}][tingkat]`" x-model="item.tingkat" class="w-full rounded border-slate-300 border px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Institusi Sekolah/Kampus</label>
                                <input type="text" :name="`pendidikan_formal[${index}][institusi]`" x-model="item.institusi" class="w-full rounded border-slate-300 border px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Jurusan</label>
                                <input type="text" :name="`pendidikan_formal[${index}][jurusan]`" x-model="item.jurusan" class="w-full rounded border-slate-300 border px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Tahun Lulus</label>
                                <input type="text" :name="`pendidikan_formal[${index}][tahun]`" x-model="item.tahun" class="w-full rounded border-slate-300 border px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- 3. KONTAK DARURAT (Dinamic AlpineJS array) -->
            <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl overflow-hidden p-6 sm:p-8">
                <h2 class="text-xl font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-indigo-500"></span> 3. Kontak Darurat
                    </div>
                    <button type="button" @click="kontak_darurat.push({nama: '', hubungan: '', telepon: ''})" class="text-sm bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded hover:bg-indigo-100 font-medium">+ Tambah</button>
                </h2>
                
                <div class="space-y-4">
                    <template x-for="(item, index) in kontak_darurat" :key="index">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border border-slate-100 bg-slate-50 rounded-lg relative group">
                            <button type="button" @click="kontak_darurat.splice(index, 1)" class="absolute top-2 right-2 text-rose-500 opacity-0 group-hover:opacity-100 transition-opacity p-1">X</button>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Nama Kontak</label>
                                <input type="text" :name="`kontak_darurat[${index}][nama]`" x-model="item.nama" class="w-full rounded border-slate-300 border px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Hubungan</label>
                                <input type="text" :name="`kontak_darurat[${index}][hubungan]`" x-model="item.hubungan" class="w-full rounded border-slate-300 border px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">No. Telepon</label>
                                <input type="text" :name="`kontak_darurat[${index}][telepon]`" x-model="item.telepon" class="w-full rounded border-slate-300 border px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- 4. PRESTASI (Dinamic AlpineJS array) -->
            <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl overflow-hidden p-6 sm:p-8">
                <h2 class="text-xl font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-indigo-500"></span> 4. Prestasi
                    </div>
                    <button type="button" @click="prestasi.push({nama: '', institusi: '', tahun: ''})" class="text-sm bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded hover:bg-indigo-100 font-medium">+ Tambah</button>
                </h2>
                
                <div class="space-y-4">
                    <template x-for="(item, index) in prestasi" :key="index">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border border-slate-100 bg-slate-50 rounded-lg relative group">
                            <button type="button" @click="prestasi.splice(index, 1)" class="absolute top-2 right-2 text-rose-500 opacity-0 group-hover:opacity-100 transition-opacity p-1">X</button>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Nama Penghargaan/Prestasi</label>
                                <input type="text" :name="`prestasi[${index}][nama]`" x-model="item.nama" class="w-full rounded border-slate-300 border px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Institusi/Penyelenggara</label>
                                <input type="text" :name="`prestasi[${index}][institusi]`" x-model="item.institusi" class="w-full rounded border-slate-300 border px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Tahun</label>
                                <input type="text" :name="`prestasi[${index}][tahun]`" x-model="item.tahun" class="w-full rounded border-slate-300 border px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- 5. SOSIAL MEDIA (Dinamic AlpineJS array) -->
            <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-xl overflow-hidden p-6 sm:p-8">
                <h2 class="text-xl font-bold text-slate-900 border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-indigo-500"></span> 5. Sosial Media
                    </div>
                    <button type="button" @click="sosial_media.push({platform: '', username: ''})" class="text-sm bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded hover:bg-indigo-100 font-medium">+ Tambah</button>
                </h2>
                
                <div class="space-y-4">
                    <template x-for="(item, index) in sosial_media" :key="index">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 border border-slate-100 bg-slate-50 rounded-lg relative group">
                            <button type="button" @click="sosial_media.splice(index, 1)" class="absolute top-2 right-2 text-rose-500 opacity-0 group-hover:opacity-100 transition-opacity p-1">X</button>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Platform (IG/LinkedIn/dll)</label>
                                <input type="text" :name="`sosial_media[${index}][platform]`" x-model="item.platform" class="w-full rounded border-slate-300 border px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">Username/Link</label>
                                <input type="text" :name="`sosial_media[${index}][username]`" x-model="item.username" class="w-full rounded border-slate-300 border px-3 py-2 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Form submit button -->
            <div class="pt-6">
                <button type="submit" class="w-full sm:w-auto bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transition-all outline-none focus:ring-4 focus:ring-amber-500 focus:ring-opacity-50">
                    Selesai & Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</body>
</html>

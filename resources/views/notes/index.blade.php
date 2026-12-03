<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Harian (Quick Notes)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen py-10">
    <div class="max-w-3xl mx-auto px-4">
        <!-- Header -->
        <header class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-900">Catatan Harian (Quick Notes)</h1>
            <p class="text-gray-600 mt-2">Kelola catatan penting Anda dengan cepat dan mudah.</p>
        </header>

        <!-- Pesan Sukses -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Tambah Catatan -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Tambah Catatan Baru</h2>
            <form action="{{ route('notes.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Catatan</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" 
                        placeholder="Masukkan judul catatan..." required>
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Isi Catatan</label>
                    <textarea name="content" id="content" rows="4" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" 
                        placeholder="Tuliskan isi catatan di sini..." required>{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg shadow transition duration-200">
                        Simpan Catatan
                    </button>
                </div>
            </form>
        </div>

        <!-- Daftar Catatan -->
        <div>
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Daftar Catatan</h2>
            @if ($notes->isEmpty())
                <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
                    Belum ada catatan. Buat catatan pertama Anda di atas!
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($notes as $note)
                        <div class="bg-white rounded-lg shadow p-6 relative">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-lg font-bold text-gray-900">{{ $note->title }}</h3>
                                <form action="{{ route('notes.destroy', $note->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-sm transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                            <p class="text-gray-700 whitespace-pre-line mb-4">{{ $note->content }}</p>
                            <div class="text-xs text-gray-400">
                                Dibuat pada: {{ $note->created_at->format('d M Y, H:i') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</body>
</html>

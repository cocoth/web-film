@extends('layouts.admin')

@section('title', 'Tambah Film')
@section('header', 'Tambah Film')

@section('content')
<div class="max-w-4xl">
    <div class="bg-gray-800 rounded-lg p-6">
        <form action="{{ route('admin.films.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-6">
                <div>
                    <label for="title" class="block text-sm font-medium mb-2">Judul Film *</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required
                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="synopsis" class="block text-sm font-medium mb-2">Sinopsis *</label>
                    <textarea id="synopsis" name="synopsis" rows="4" required
                              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">{{ old('synopsis') }}</textarea>
                    @error('synopsis')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="release_year" class="block text-sm font-medium mb-2">Tahun Rilis *</label>
                    <input type="number" id="release_year" name="release_year" value="{{ old('release_year') }}" required
                           min="1900" max="{{ date('Y') + 5 }}"
                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                    @error('release_year')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Genre * (Pilih minimal 1)</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($genres as $genre)
                            <label class="flex items-center space-x-2 bg-gray-700 p-3 rounded-md cursor-pointer hover:bg-gray-600">
                                <input type="checkbox" name="genres[]" value="{{ $genre->id }}"
                                       {{ in_array($genre->id, old('genres', [])) ? 'checked' : '' }}
                                       class="rounded bg-gray-600 border-gray-500 text-red-600 focus:ring-red-500">
                                <span>{{ $genre->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('genres')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="thumbnail" class="block text-sm font-medium mb-2">Thumbnail * (JPG, PNG, max 2MB)</label>
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/jpg" required
                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                    @error('thumbnail')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="video" class="block text-sm font-medium mb-2">Video Film * (MP4)</label>
                    <input type="file" id="video" name="video" accept="video/mp4,video/mpeg,video/quicktime" required
                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                    <p class="text-sm text-gray-400 mt-1">Upload video mungkin memakan waktu lama tergantung ukuran file. Harap tunggu hingga selesai.</p>
                    @error('video')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex space-x-4">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md">
                        Simpan Film
                    </button>
                    <a href="{{ route('admin.films.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-md">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

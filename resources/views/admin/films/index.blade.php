@extends('layouts.admin')

@section('title', 'Kelola Film')
@section('header', 'Kelola Film')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold">Daftar Film</h2>
        <a href="{{ route('admin.films.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md">
            + Tambah Film
        </a>
    </div>

    <div class="bg-gray-800 rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Film</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Tahun</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Genre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Rating</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Views</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                @foreach($films as $film)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset('storage/' . $film->thumbnail) }}"
                                     alt="{{ $film->title }}"
                                     class="w-12 h-16 object-cover rounded">
                                <span class="font-medium">{{ $film->title }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">{{ $film->release_year }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach($film->genres->take(2) as $genre)
                                    <span class="bg-red-600 px-2 py-1 rounded text-xs">{{ $genre->name }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="ml-1">{{ number_format($film->average_rating, 1) }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">{{ number_format($film->views) }}</td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.films.edit', $film) }}"
                                   class="text-blue-500 hover:text-blue-600">Edit</a>
                                <form action="{{ route('admin.films.destroy', $film) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus film ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-600">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $films->links() }}
    </div>
</div>
@endsection

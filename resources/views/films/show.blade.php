@extends('layouts.app')

@section('title', $film->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Video Player -->
            <div class="bg-black rounded-lg overflow-hidden mb-6">
                @if($film->video_path)
                    <video controls class="w-full aspect-video" controlsList="nodownload">
                        <source src="{{ asset('storage/' . $film->video_path) }}" type="video/mp4">
                        Browser Anda tidak mendukung video tag.
                    </video>
                @else
                    <div class="w-full aspect-video flex items-center justify-center bg-gray-800">
                        <p class="text-gray-400">Video tidak tersedia</p>
                    </div>
                @endif
            </div>

            <!-- Film Info -->
            <div class="bg-gray-800 rounded-lg p-6 mb-6">
                <h1 class="text-3xl font-bold mb-2">{{ $film->title }}</h1>

                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-400 mb-4">
                    <span>{{ $film->release_year }}</span>
                    <span>👁️ {{ number_format($film->views) }} views</span>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span class="ml-1">{{ number_format($film->average_rating, 1) }} ({{ $film->total_ratings }} rating)</span>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach($film->genres as $genre)
                        <span class="bg-red-600 px-3 py-1 rounded-full text-sm">{{ $genre->name }}</span>
                    @endforeach
                </div>

                <h2 class="text-xl font-semibold mb-2">Sinopsis</h2>
                <p class="text-gray-300 leading-relaxed">{{ $film->synopsis }}</p>
            </div>

            <!-- Rating Section -->
            @auth
                <div class="bg-gray-800 rounded-lg p-6 mb-6">
                    <h2 class="text-xl font-semibold mb-4">Berikan Rating</h2>
                    <form action="{{ route('ratings.store', $film) }}" method="POST">
                        @csrf
                        <div class="flex items-center gap-2">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="submit" name="rating" value="{{ $i }}"
                                        class="text-3xl {{ $userRating && $userRating->rating >= $i ? 'text-yellow-500' : 'text-gray-600' }} hover:text-yellow-500 transition">
                                    ★
                                </button>
                            @endfor
                        </div>
                        @if($userRating)
                            <p class="text-sm text-gray-400 mt-2">Rating Anda: {{ $userRating->rating }}/5</p>
                        @endif
                    </form>
                </div>

                <!-- Comment Form -->
                <div class="bg-gray-800 rounded-lg p-6 mb-6">
                    <h2 class="text-xl font-semibold mb-4">Tulis Komentar</h2>
                    <form action="{{ route('comments.store', $film) }}" method="POST">
                        @csrf
                        <textarea name="comment" rows="4"
                                  class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500"
                                  placeholder="Tulis komentar Anda..." required></textarea>
                        @error('comment')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="mt-4 bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md">
                            Kirim Komentar
                        </button>
                    </form>
                </div>
            @else
                <div class="bg-gray-800 rounded-lg p-6 mb-6 text-center">
                    <p class="text-gray-400 mb-4">Login untuk memberikan rating dan komentar</p>
                    <a href="{{ route('login') }}" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md inline-block">
                        Login
                    </a>
                </div>
            @endauth

            <!-- Comments -->
            <div class="bg-gray-800 rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4">Komentar ({{ $film->comments->count() }})</h2>
                @if($film->comments->count() > 0)
                    <div class="space-y-4">
                        @foreach($film->comments as $comment)
                            <div class="border-b border-gray-700 pb-4">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <p class="font-semibold">{{ $comment->user->name }}</p>
                                        <p class="text-sm text-gray-400">{{ $comment->created_at->diffForHumans() }}</p>
                                    </div>
                                    @auth
                                        @if($comment->user_id === auth()->id() || auth()->user()->isAdmin())
                                            <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-600 text-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>
                                <p class="text-gray-300 mt-2">{{ $comment->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400">Belum ada komentar.</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-gray-800 rounded-lg p-4 sticky top-4">
                <img src="{{ asset('storage/' . $film->thumbnail) }}"
                     alt="{{ $film->title }}"
                     class="w-full rounded-lg mb-4">

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Tahun Rilis:</span>
                        <span>{{ $film->release_year }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Views:</span>
                        <span>{{ number_format($film->views) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Rating:</span>
                        <span>{{ number_format($film->average_rating, 1) }}/5</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Total Rating:</span>
                        <span>{{ $film->total_ratings }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

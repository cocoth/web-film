@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-gray-800 rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Total Film</p>
                    <p class="text-3xl font-bold mt-2">{{ $stats['total_films'] }}</p>
                </div>
                <div class="text-4xl">🎬</div>
            </div>
        </div>

        <div class="bg-gray-800 rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Total User</p>
                    <p class="text-3xl font-bold mt-2">{{ $stats['total_users'] }}</p>
                </div>
                <div class="text-4xl">👥</div>
            </div>
        </div>

        <div class="bg-gray-800 rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Total Views</p>
                    <p class="text-3xl font-bold mt-2">{{ number_format($stats['total_views']) }}</p>
                </div>
                <div class="text-4xl">👁️</div>
            </div>
        </div>

        <div class="bg-gray-800 rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Total Komentar</p>
                    <p class="text-3xl font-bold mt-2">{{ $stats['total_comments'] }}</p>
                </div>
                <div class="text-4xl">💬</div>
            </div>
        </div>
    </div>

    <!-- Recent Films & Popular Films -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Films -->
        <div class="bg-gray-800 rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Film Terbaru</h2>
            <div class="space-y-3">
                @foreach($recentFilms as $film)
                    <div class="flex items-center justify-between border-b border-gray-700 pb-3">
                        <div class="flex items-center space-x-3">
                            <img src="{{ asset('storage/' . $film->thumbnail) }}"
                                 alt="{{ $film->title }}"
                                 class="w-12 h-16 object-cover rounded">
                            <div>
                                <p class="font-semibold">{{ $film->title }}</p>
                                <p class="text-sm text-gray-400">{{ $film->release_year }}</p>
                            </div>
                        </div>
                        <span class="text-sm text-gray-400">{{ $film->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Popular Films -->
        <div class="bg-gray-800 rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Film Terpopuler</h2>
            <div class="space-y-3">
                @foreach($popularFilms as $film)
                    <div class="flex items-center justify-between border-b border-gray-700 pb-3">
                        <div class="flex items-center space-x-3">
                            <img src="{{ asset('storage/' . $film->thumbnail) }}"
                                 alt="{{ $film->title }}"
                                 class="w-12 h-16 object-cover rounded">
                            <div>
                                <p class="font-semibold">{{ $film->title }}</p>
                                <p class="text-sm text-gray-400">{{ $film->release_year }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm">👁️ {{ number_format($film->views) }}</p>
                            <p class="text-sm text-gray-400">⭐ {{ number_format($film->average_rating, 1) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

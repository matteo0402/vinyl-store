@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($vinyls as $vinyl)
            <div class="bg-white p-4 rounded shadow">
                <img src="{{ $vinyl->image_url ?? 'https://via.placeholder.com/300x300?text=Vinyl' }}" alt="{{ $vinyl->title }}" class="mb-4 w-full h-64 object-cover rounded">

                <h2 class="text-xl font-semibold">{{ $vinyl->title }}</h2>
                <p class="text-gray-600">by {{ $vinyl->artist?->name ?? 'Unknown Artist' }}</p>
                <p class="text-gray-500">Label: {{ $vinyl->label?->name ?? 'Unknown' }}</p>
                <p class="text-gray-700 mt-2">Price: €{{ number_format($vinyl->price, 2) }}</p>
                <p class="text-gray-500">Speed: {{ $vinyl->speed }} RPM | Size: {{ $vinyl->size }}"</p>
                <p class="text-gray-500">Stock: {{ $vinyl->stock }}</p>

                <div class="mt-3">
                    <h3 class="font-medium">Tracks:</h3>
                    <ul class="list-disc list-inside text-gray-600">
                        @foreach($vinyl->tracks as $track)
                            <li>
                                {{ $track->side }}{{ $track->position }}: {{ $track->title }}
                                @if($track->artists->isNotEmpty())
                                    <span class="text-gray-500 text-sm">(feat.
                                         @foreach($track->artists as $artist)
                                            <a href="{{ route('vinyls.create', $artist->artist_id) }}" class="underline hover:text-blue-600">
                                                {{ $artist->name }}
                                            </a>@if(!$loop->last), @endif
                                        @endforeach
                                        <a>)</a>
                                    </span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-3">
                    <h3 class="font-medium">Tags:</h3>
                    <ul class="list-disc list-inside text-gray-600">
                        @foreach($vinyl->tags as $tag)
                            <li>
                                {{ $tag->name }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $vinyls->links() }}
    </div>
@endsection

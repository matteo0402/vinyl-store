<x-app-layout>
    <div class="w-full max-w-7xl mx-auto">

        <h2 class="text-2xl font-semibold">{{ $vinyl->title }}</h2>
        <a
            href="{{ route('vinyls.create', $vinyl->artist->artist_id) }}"
            class="text-lg text-gray-600 underline hover:text-blue-600"
        >
            {{ $vinyl->artist->name }}
        </a>
        <img
            src="{{ $vinyl->image_url ?? 'https://placehold.co/200x200/orange/white' }}"
            alt="{{ $vinyl->title }}"
            class="mb-4 object-cover rounded h-64"
        >
        <p>{{ $vinyl->description }}</p>
        <div class="mt-3">
            <h3 class="font-medium">Tags:</h3>
            @include('vinyls.partials.tag-list')
        </div>

        <div class="mt-3">
            <h3 class="font-medium">Tracks:</h3>
            @include('vinyls.partials.track-list')
        </div>


    </div>
</x-app-layout>

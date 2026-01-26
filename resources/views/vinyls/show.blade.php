<x-app-layout>
    <div class="w-full max-w-7xl mx-auto">

        <div class="flex flex-row gap-8">
            <img
                src="{{ $vinyl->image_url ?? 'https://placehold.co/200x200/orange/white' }}"
                alt="{{ $vinyl->title }}"
                class="mb-4 object-cover h-92"
            >
            <div class="flex flex-col gap-2">
                <h2 class="text-4xl font-semibold">{{ $vinyl->title }}</h2>
                <a
                    href="{{ route('vinyls.create', $vinyl->artist->artist_id) }}"
                    class="text-lg text-gray-600 underline hover:text-blue-600"
                >
                    {{ $vinyl->artist->name }}
                </a>

                <div class="flex flex-col gap-2">
                    {{number_format($vinyl->price, 2, ',', '.')}}
                </div>

                <p>{{$vinyl->description}}</p>

                <div class="flex flex-row gap-2">
                    <x-button class="w-full" color="primary">Køb nu</x-button>
                    @includeWhen(auth()->check() ,'vinyls.partials.favorite-button')

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">LOGUD</button>
                    </form>

                </div>
            </div>

        </div>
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

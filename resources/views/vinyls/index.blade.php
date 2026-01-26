<x-app-layout>
    <div class="w-full max-w-7xl mx-auto">
        <div class="grid grid-cols-4 gap-4">
            @foreach($vinyls as $vinyl)
                <div class="bg-white p-4 rounded shadow">
                    <img
                        src="{{ $vinyl->image_url ?? 'https://placehold.co/200x200/orange/white' }}"
                        alt="{{ $vinyl->title }}"
                        class="mb-4 object-cover rounded w-full"
                    >

                    <h2 class="text-md font-semibold">
                        <a href="{{ route('vinyls.show', $vinyl) }}">{{ Str::limit($vinyl->title, 20) }}</a>
                    </h2>
                    <p class="text-sm text-gray-600">{{ $vinyl->artist->name }}</p>
                    <button class="btn btn-primary mt-4 w-full border border-gray-300 rounded-md">
                        kr. {{ number_format($vinyl->price) }}
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-6">
        {{ $vinyls->links() }}
    </div>
</x-app-layout>

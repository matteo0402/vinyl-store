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

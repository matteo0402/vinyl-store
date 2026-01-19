<ul class="list-disc list-inside text-gray-600">
    @foreach($vinyl->tags as $tag)
        <li>
            {{ $tag->name }}
        </li>
    @endforeach
</ul>

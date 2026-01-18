@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Create New Vinyl</h1>

    <form action="{{ route('vinyls.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <!-- Title -->
        <div>
            <label class="block font-medium">Title</label>
            <input type="text" name="title" value="{{ old('title') }}" class="w-full border rounded p-2">
            @error('title') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Description -->
        <div>
            <label class="block font-medium">Description</label>
            <textarea name="description" class="w-full border rounded p-2">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Artist -->
        <div>
            <label class="block font-medium">Artist</label>
            <select name="artist_id" class="w-full border rounded p-2">
                <option value="">Select Artist</option>
                @foreach($artists as $artist)
                    <option value="{{ $artist->artist_id }}" {{ old('artist_id') == $artist->artist_id ? 'selected' : '' }}>
                        {{ $artist->name }}
                    </option>
                @endforeach
            </select>
            <input type="text" name="new_artist" placeholder="Or add new artist" class="mt-1 w-full border rounded p-2" value="{{ old('new_artist') }}">
            @error('artist_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Label -->
        <div>
            <label class="block font-medium">Label</label>
            <select name="label_id" class="w-full border rounded p-2">
                <option value="">Select Label</option>
                @foreach($labels as $label)
                    <option value="{{ $label->label_id }}" {{ old('label_id') == $label->label_id ? 'selected' : '' }}>
                        {{ $label->name }}
                    </option>
                @endforeach
            </select>
            <input type="text" name="new_label" placeholder="Or add new label" class="mt-1 w-full border rounded p-2" value="{{ old('new_label') }}">
            @error('label_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Size and Speed -->
        <div class="flex gap-4">
            <div>
                <label class="block font-medium">Size</label>
                <select name="size" class="border rounded p-2">
                    @foreach(['7','10','12'] as $size)
                        <option value="{{ $size }}" {{ old('size') == $size ? 'selected' : '' }}>{{ $size }}"</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium">Speed (RPM)</label>
                <select name="speed" class="border rounded p-2">
                    @foreach(['33','45','78'] as $speed)
                        <option value="{{ $speed }}" {{ old('speed') == $speed ? 'selected' : '' }}>{{ $speed }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium">Vinyl Count</label>
                <input type="number" name="vinyl_count" value="{{ old('vinyl_count', 1) }}" min="1" class="border rounded p-2 w-20">
            </div>
        </div>

        <!-- Condition -->
        <div>
            <label class="block font-medium">Condition</label>
            <input type="text" name="condition" value="{{ old('condition') }}" class="w-full border rounded p-2">
        </div>

        <!-- Price -->
        <div>
            <label class="block font-medium">Price (€)</label>
            <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="w-full border rounded p-2">
        </div>

        <!-- Release Year -->
        <div>
            <label class="block font-medium">Release Year</label>
            <input type="number" name="release_year" value="{{ old('release_year') }}" class="w-full border rounded p-2">
        </div>

        <!-- Stock -->
        <div>
            <label class="block font-medium">Stock</label>
            <input type="number" name="stock" value="{{ old('stock', 0) }}" class="w-full border rounded p-2">
        </div>

        <!-- Tags -->
        <div>
            <label class="block font-medium">Tags</label>
            <select name="tags[]" class="w-full border rounded p-2" multiple>
                @foreach($tags as $tag)
                    <option value="{{ $tag->tag_id }}" {{ collect(old('tags'))->contains($tag->tag_id) ? 'selected' : '' }}>
                        {{ $tag->name }}
                    </option>
                @endforeach
            </select>
            <input type="text" name="new_tags" placeholder="Comma-separated new tags" class="mt-1 w-full border rounded p-2" value="{{ old('new_tags') }}">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded mt-4">
            Create Vinyl
        </button>
    </form>
@endsection

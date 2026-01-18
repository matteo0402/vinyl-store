<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVinylRequest;
use App\Http\Requests\UpdateVinylRequest;
use App\Http\Resources\VinylResource;
use App\Models\Artist;
use App\Models\Label;
use App\Models\Tag;
use App\Models\Vinyl;

class VinylController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vinyls = VinylResource::collection(
            Vinyl::with(['artist', 'label', 'tracks', 'tracks.artists', 'tags'])->paginate(20)
        );

        return view('vinyls.index', compact('vinyls'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $artists = Artist::query()->get();
        $labels = Label::query()->get();
        $tags = Tag::query()->get();

        return view('vinyls.create', compact('artists', 'labels', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVinylRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Vinyl $vinyl)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vinyl $vinyl)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVinylRequest $request, Vinyl $vinyl)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vinyl $vinyl)
    {
        //
    }
}

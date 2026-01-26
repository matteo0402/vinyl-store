<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Vinyl;

class FavoritesController extends Controller
{
    /**
     * Store a new favorite in the database.
     *
     * @param  Vinyl $vinyl
     */
    public function store(Vinyl $vinyl)
    {
        $vinyl->favorite();
    }

    /**
     * Delete the favorite.
     *
     * @param Vinyl $vinyl
     */
    public function destroy(Vinyl $vinyl)
    {
        $vinyl->unfavorite();
    }
}

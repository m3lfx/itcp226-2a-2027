<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artist;

class ArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::all();
        // dd($artists);
        return view('artist.index', compact('artists'));
    }

    public function create()
    {
        return view('artist.create');
    }

    public function store(Request $request)
    {
        $name = trim($request->artist_name);
        $country = $request->country;
        // $image = ;
        $artist = new Artist;
        $artist->artist_name = $name;
        $artist->country = $country;
        $artist->img_path = $request->img_path;
        $artist->save();
        return redirect('artists');
        // dd($request->country);
    }

    public function edit(String $id)
    {
        $artist = Artist::find($id);
        // dd(compact('artist'));
        return view('artist.edit',  compact('artist'));
        // dd($artist);
    }

    public function update(Request $request, String $id)
    {
        $artist = Artist::find($id);
        $artist->artist_name = $request->artist_name;
        $artist->country = $request->country;
        $artist->img_path = $request->img_path;
        $artist->save();
        return redirect('artists');
        // dd($artist);
    }

    public function delete($id)
    {
        Artist::destroy($id);
        return redirect('artists');
    }
}

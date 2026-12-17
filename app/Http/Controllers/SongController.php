<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;
use DB;

class SongController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $songs = DB::table('songs')
            ->join('albums', 'albums.id', '=', 'songs.album_id')
            // ->where('deleted_at', NULL)
            ->select('songs.id', 'songs.title as song_name', 'songs.description', 'albums.album_name as album_title')
            ->orderBy('songs.id', 'DESC')
            ->paginate(10);
        // dd($songs);
        return view('song.index', compact('songs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Song $song)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Song $song)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Song $song)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Song $song)
    {
        //
    }
}

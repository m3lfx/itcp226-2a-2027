<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\Album;
use Illuminate\Http\Request;
use DB;
use Validator;

class SongController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $songs = DB::table('songs')
        //     ->join('albums', 'albums.id', '=', 'songs.album_id')
        //     // ->where('deleted_at', NULL)
        //     ->whereNull('deleted_at')
        //     ->select('songs.id', 'songs.title as song_name', 'songs.description', 'albums.album_name as album_title')
        //     ->orderBy('songs.created_at', 'DESC')
        //     ->paginate(10);
        $songs = Song::withTrashed()
            ->orderBy('songs.created_at', 'DESC')
            ->paginate(10);
        // dd($songs);
        return view('song.index', compact('songs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $albums = Album::all();
        return view('song.create', compact('albums'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:3',
            'description' => 'required',
        ]);
        Song::create([
            'title' => trim($request->title),
            'description' => $request->description,
            'album_id' => $request->album_id
        ]);
        return redirect()->route('songs.index');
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
    public function edit(string $id)
    {
        $song = Song::find($id);
        dd($song);
        $album = Album::where('id', $song->album_id)->first();
        // dd($album);
        $albums = Album::where('id', '<>', $song->album_id)->get();
        // dd($albums);
        return view('song.edit', compact('albums', 'song', 'album'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = [
            'title' => ['required', 'max:30'],
            'description' => ['required', 'min:5', 'max:200'],
            'album_id' => 'required'
        ];
        $messages = ['title.required' => 'ito ay  kailangan', 'description.required' => 'may laman dapat', 'min' => 'too short'];
        // dd($request->all());
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        $song = Song::where('id', $id)->update([
            'title' => $request->title,
            'description' => $request->description,
            'album_id' => $request->album_id
        ]);
        return redirect()->route('songs.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $song = Song::destroy($id);
        return redirect()->back();
    }

    public function restore(string $id)
    {
        $song = Song::withTrashed()->where('id', $id)->restore();
        return redirect()->route('songs.index');
    }
}

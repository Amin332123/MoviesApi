<?php

namespace App\Http\Controllers;

use App\Models\movie;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AuthorizesRequests;
    public function index()
    {
        $this->authorize('viewAny', movie::class);
        $movies = movie::where('user_id', auth()->id())->get();
        return response()->json(['movies' => $movies]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', movie::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'required',
            'release_year' => 'required'
        ]);
      
        $movie = $request->user()->movies()->create($validated);

        return response()->json(['message' => 'movie created successfully', 'movie' => $movie ], 201);



    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $movie = movie::where('id', $id)->first();

        $this->authorize('view', $movie);

        return response()->json(['message' => 'movie sent successfully' , 'movie' => movie::where('id', $movie->id)->get()]);
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(movie $movie)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $movie = movie::where('id', $id)->first();
        $this->authorize('update', $movie);
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:255',
          

        ]);

        $movie->update($validated);
        

        return response()->json(['message' => 'move updated successfully', 'movie' => $movie->fresh() ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $movie = movie::where('id', $id)->first();
        $this->authorize('delete', $movie);

        $movie->delete();

        return response()->json(['message' => 'Movie deleted']);
    }
}

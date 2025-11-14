<?php

namespace App\Http\Controllers;

use App\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return response()->json(Movie::with(['genres', 'actors', 'productionCompanies'])->get(), 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to retrieve movies'], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'year' => 'required|digits:4',
                'release' => 'required|date',
                'runtime' => 'required|string',
                'director' => 'required|string|max:255',
                'imdb_votes' => 'required|integer|min:0',
                'genres' => 'sometimes|array',
                'genres.*' => 'exists:genres,id',
                'actors' => 'sometimes|array',
                'actors.*' => 'exists:actors,id',
                'production_companies' => 'sometimes|array',
                'production_companies.*' => 'exists:production_companies,id'
            ]);

            $movie = Movie::create($request->except(['genres', 'actors', 'production_companies']));
            
            if ($request->has('genres')) {
                $movie->genres()->attach($request->genres);
            }
            if ($request->has('actors')) {
                $movie->actors()->attach($request->actors);
            }
            if ($request->has('production_companies')) {
                $movie->productionCompanies()->attach($request->production_companies);
            }
            
            $movie->load(['genres', 'actors', 'productionCompanies']);
            return response()->json($movie, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            \Log::error('Error creating movie: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to create movie. Check server logs for more details.'], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Movie  $movie
     * @return \Illuminate\Http\Response
     */
    public function show(Movie $movie)
    {
        try {
            $movie->load(['genres', 'actors', 'productionCompanies']);
            return response()->json($movie, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Movie not found'], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Movie  $movie
     * @return \Illuminate\Http\Response
     */
    public function edit(Movie $movie)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Movie  $movie
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Movie $movie)
    {
        try {
            $validated = $request->validate([
                'title' => 'sometimes|string|max:255',
                'year' => 'sometimes|digits:4',
                'release' => 'sometimes|date',
                'runtime' => 'sometimes|string',
                'director' => 'sometimes|string|max:255',
                'imdb_votes' => 'sometimes|integer|min:0',
                'genres' => 'sometimes|array',
                'genres.*' => 'exists:genres,id',
                'actors' => 'sometimes|array',
                'actors.*' => 'exists:actors,id',
                'production_companies' => 'sometimes|array',
                'production_companies.*' => 'exists:production_companies,id'
            ]);

            $movie->update($request->except(['genres', 'actors', 'production_companies']));
            
            if ($request->has('genres')) {
                $movie->genres()->sync($request->genres);
            }

            if ($request->has('actors')) {
                $movie->actors()->sync($request->actors);
            }

            if ($request->has('production_companies')) {
                $movie->productionCompanies()->sync($request->production_companies);
            }

            $movie->load(['genres', 'actors', 'productionCompanies']);
            return response()->json($movie, 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update movie'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Movie  $movie
     * @return \Illuminate\Http\Response
     */
    public function destroy(Movie $movie)
    {
        try {
            $movie->delete();
            return response()->json(null, 204);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete movie'], 500);
        }
    }
}

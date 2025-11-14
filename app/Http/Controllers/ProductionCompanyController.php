<?php

namespace App\Http\Controllers;

use App\ProductionCompany;
use Illuminate\Http\Request;

class ProductionCompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return response()->json(ProductionCompany::all(), 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to retrieve production companies'], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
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
                'name' => 'required|string|max:255'
            ]);

            $productionCompany = ProductionCompany::create($validated);
            return response()->json($productionCompany, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to create production company'], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\ProductionCompany  $productionCompany
     * @return \Illuminate\Http\Response
     */
    public function show(ProductionCompany $productionCompany)
    {
        try {
            return response()->json($productionCompany, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to retrieve production company'], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\ProductionCompany  $productionCompany
     * @return \Illuminate\Http\Response
     */
    public function edit(ProductionCompany $productionCompany)
    {
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\ProductionCompany  $productionCompany
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ProductionCompany $productionCompany)
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|string|max:255'
            ]);

            $productionCompany->update($validated);
            return response()->json($productionCompany, 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update production company'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\ProductionCompany  $productionCompany
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProductionCompany $productionCompany)
    {
        try {
            $productionCompany->delete();
            return response()->json(null, 204);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete production company'], 500);
        }
    }
}

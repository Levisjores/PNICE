<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class CitizenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Citizen::all());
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
        try
        {
        $request->validate([
            'first_name' => "required",
            'last_name' => "required",
            'gender' => "required",
            'place_of_birth' => "required",
            'date_of_birth' => "required",
            'national_id' => "required"
        ]);

        $citizen = Citizen::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'date_of_birth' => $request->date_of_birth,
            'place_of_birth' => $request->place_of_birth,
            'gender' => $request->gender,
            'national_id' => $request->national_id,
        ]);

        return response()->json([
            'success' => true,
            'data' =>$citizen,
        ], 201);
    } catch (\Illuminate\Validation\ValidationException $e) {
        // Erreurs de validation
        return response()->json([
            'success' => false,
            'errors' => $e->errors()
        ], 422);
    }catch (\Exception $e) {
        // Autres erreurs (ex: DB, logique)
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $citizen = Citizen::findOrFail($id);
        $citizen->update($request->all());
        return response()->json($citizen);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $citizen = Citizen::findOrFail($id);
        $citizen->delete();
        return response()->json(['message' => 'Citoyen supprimé avec succès']);
    }
}

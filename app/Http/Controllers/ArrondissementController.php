<?php

namespace App\Http\Controllers;

use App\Models\Arrondissement;
use App\Models\Departement;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ArrondissementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($departement_id)
    {
        $id_region = Departement::all()->where('id', $departement_id)->first();
        return response()->json(Arrondissement::all()->where('region_id', $id_region->region_id)->where('departement_id', $departement_id));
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
        try {
            $request->validate([
                'nom_arrondissement' => 'required',
                'id_departement' => 'required|numeric',
            ]);

            $ids = Departement::all()->where('id', $request->id_departement)->first();
            $arrondissement = Arrondissement::create([
                'nom_arrondissement' => $request->nom_arrondissement,
                'departement_id' => $request->id_departement,
                'region_id' => $ids->region_id,
            ]);
            return response()->json([
                'success' => true,
                'message' => $request
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->errors()
            ],422);
        } catch (Exception $e){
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

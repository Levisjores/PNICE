<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\Region;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use PhpParser\Node\Stmt\TryCatch;

class DepartementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($region_id)
    {
        return response()->json(Departement::all()->where('region_id',$region_id));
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
                'nom_departement' => 'required',
                'region_id' => 'required'
            ]);
            //$region = Region::where('nom_region', $request->nom_region)->first();
            $departement = Departement::create([
                'nom_departement' => $request->nom_departement,
                'region_id' => $request->region_id
            ]);
            return response()->json([
                'success' => true,
                'message' => $request
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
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

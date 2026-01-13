<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\Region;
use Illuminate\Foundation\Exceptions\Renderer\Exception;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;


class RegionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Region::all());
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
                'nom_region' => 'required',
            ]);

            $region = Region::create([
                'nom_region' => $request->nom_region
            ]);
            return response()->json([
                'success' => true,
                'message' => $request
            ]);
        } catch (\Throwable $th) {
            return throw $th;
        } catch(\Exception $e){
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        } catch (ValidationException $e){
            return response()->json([
                'success' => false,
                'message' => $e->errors()
            ], 422);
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
        $region = Region::findOrFail($id);
        $region->delete();
        //$departement = Departement::findOrFail();
        return response()->json(['message' => 'Information supprimer avec succes']);
    }
}

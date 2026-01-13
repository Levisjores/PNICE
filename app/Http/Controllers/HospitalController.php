<?php

namespace App\Http\Controllers;

use App\Models\Hopital;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;

class HospitalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
         $query = Hopital::query();

        //  if ($request->filled('region')) {
        //      $query->where('region', $request->region);
        //  }

        //  if ($request->filled('departement')) {
        //      $query->where('departement', $request->departement);
        //  }

         
             
         

         return response()->json($query->where('region', $request->region)->where('departement', $request->departement)->where('arrondissement', $request->arrondissement)->get());
        
        //    return response()->json(Hopital::all()->where('region', $request->region)->where('departement', $request->departement)->where('arrondissement', $request->arrondissement));
        } catch (ValidationException $ve) {
            return response()->json([
                'message' => 'probleme de requete',
                'filter_error' => $ve->errors()
            ]);
        }
         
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
        try{
        $request->validate([
            'hospital_name' => 'required',
            'region' => 'required',
            'departement' => 'required',
            'arrondissement' => 'required',
            'responsable_name' => 'required',
            'gender' => 'required',
            'email' => 'required|email',
            'date_of_birth' => 'required|date',
            'place_of_birth' => 'required',
            'national_id' => 'required|min:10|max:10',
        ]);

        $hospital = Hopital::create([
            'hospital_name' => $request->hospital_name,
            'region' => $request->region,
            'departement' => $request->departement,
            'arrondissement' => $request->arrondissement,
            'responsable_name' => $request->responsable_name,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'place_of_birth' => $request->place_of_birth,
            'national_id' => $request->national_id,
        ]);

        $user = User::create([
            'name' => $request->responsable_name,
            'email' => $request->email,
            'role' => 'responsablehospital',
            'password' => Hash::make('123456'),
        ]);
    }catch (ValidationException $e) {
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
        $hospital = Hopital::findOrFail($id);
        $hospital->delete();
        return response()->json(['message' => 'hopital supprimer avec succes']);
    }
}

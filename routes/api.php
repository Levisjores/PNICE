<?php

use App\Http\Controllers\ArrondissementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CitizenController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\RegionController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () 
{
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    //les route pour les citizen

    Route::post('/createcitizen', [CitizenController::class, 'store']);
    Route::get('/getcitizen', [CitizenController::class, 'index']);
    Route::put('updatecitizen/{id}', [CitizenController::class, 'update']);
    Route::delete('/deletecitizen/{id}', [CitizenController::class, 'destroy']);


    //les routes pour les hopitaux

    Route::post('/createhopital', [HospitalController::class, 'store']); //pour l'ajout
    Route::get('/listhopital', [HospitalController::class, 'index']); //pour afficher
    Route::delete('/deletehopital/{id}', [HospitalController::class, 'destroy']); //pour suoorimer

    //les route pour les regions
    Route::post('/addregion', [RegionController::class, 'store']); //pour l'ajout
    Route::get('/listregion', [RegionController::class, 'index']);
    Route::delete('/removeregion/{id}', [RegionController::class, 'destroy']);


    //route pour les departments
    Route::post('/adddepartement', [DepartementController::class, 'store']); //pour l'ajout
    Route::get('/listdepartement/{region_id}', [DepartementController::class, 'index']);
    Route::delete('/removedepartement/{id}', [DepartementController::class, 'destroy']);

    //reoutes pour les arrondissements
    Route::post('/addarrondissement', [ArrondissementController::class, 'store']); //pour l'ajout
    Route::get('/listarrondissement/{departement_id}', [ArrondissementController::class, 'index']);
    Route::delete('/removearrondissement/{id}', [ArrondissementController::class, 'destroy']);

});

Route::get('/test', function () {
    return response()->json(['message' => 'API OK']);
});


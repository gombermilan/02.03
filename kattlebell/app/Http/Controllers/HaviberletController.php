<?php

namespace App\Http\Controllers;

use App\Models\haviberlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HaviberletController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(haviberlet $haviberlet)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(haviberlet $haviberlet)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make(
        $request->all(),
        [
            'honap' => 'required|integer|min:1|max:12',
            'ar' => 'required|integer'
        ],
        [
            'honap.required'        => 'A hónap megadása kötelező.',
            'ar.required' => 'Az ár megadása kötelező.'
        ]
    );

    if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Adatok nem mefelelőek.',
                'errors' => $validator->errors()->toArray()
            ], 422);
        }

         $haviberlet = haviberlet::findOrFail($id);

         $haviberlet->honap = $request->honap;
         $haviberlet->ar = $request->ar;
         $haviberlet->save();

         return response()->json([
            'success' => true,
            'message' => 'A bérlet adatai sikeresen módosítva.',
            'adatok' => $haviberlet
        ], 200);
    }

   

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(haviberlet $haviberlet)
    {
        //
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\felszereles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FelszerelesController extends Controller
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
        $validator = Validator::make(
        $request->all(),
        [
            'id'          => 'required|integer|unique:felszereles,id',
            'nev'         => 'required|string|max:100',
            'suly'        => 'required|numeric|min:0',
            'kategoriaId' => 'required|integer|exists:kategoria,id',
        ],
        [
            'id.required'          => 'Az azonosító megadása kötelező.',
            'id.integer'           => 'Az azonosító csak szám lehet.',
            'id.unique'            => 'Ilyen azonosítóval már létezik felszerelés.',
            'nev.required'         => 'A felszerelés neve megadása kötelező.',
            'suly.required'        => 'A súly megadása kötelező.',
            'kategoriaId.required' => 'A kategória megadása kötelező.',
        ]
    );

    if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Adatok nem mefelelőek.',
                'errors' => $validator->errors()->toArray()
            ], 422);
        }

        $newRecord = new felszereles();

        $newRecord->id = $request->id;
        $newRecord->nev = $request->nev;
        $newRecord->suly = $request->suly;
        $newRecord->kategoriaId = $request->kategoriaId;

        $newRecord->save();
        return response()->json(data: ['success' => true, 'message' => 'Sikeres mentés'], status: 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(felszereles $felszereles)
    {
        //
    }

    public function felszerelesek(){
        $felszerelesek = felszereles::with(['kategoria'])->get();
        return response()->json($felszerelesek);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(felszereles $felszereles)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, felszereles $felszereles)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(felszereles $felszereles)
    {
        //
    }
}

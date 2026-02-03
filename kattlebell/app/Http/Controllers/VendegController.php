<?php

namespace App\Http\Controllers;

use App\Models\haviberlet;
use App\Models\vendeg;
use Illuminate\Http\Request;

class VendegController extends Controller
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
    public function show($id)
    {
        $vendeg = vendeg::with(['haviberlet'])->findOrFail($id);
        return response()->json($vendeg);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(vendeg $vendeg)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, vendeg $vendeg)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $vendeg = vendeg::find($id);

        if (!$vendeg) {
            return response()->json([
                'success' => false,
                'message' => 'A megadott vendég nem található.'
            ], 404);
        }

        $vendeg->delete();

        return response()->json([
            'success' => true,
            'message' => 'A vendég sikeresen törölve.'
        ], 200);
    }
}

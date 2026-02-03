<?php

namespace App\Http\Controllers;

use App\Models\kolcsonzes;
use Illuminate\Http\Request;

class KolcsonzesController extends Controller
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
    public function show(kolcsonzes $kolcsonzes)
    {
        //
    }

    public function kolcsonzes(){
        $kolcsonzesek = Kolcsonzes::with([
        'vendeg:id,nev',
        'felszereles:id,nev,kategoriaId',
        'felszereles.kategoria:id,nev,img'
        ])
        ->where('visszahozta', 0)
        ->get()
        ->map(function ($k) {
            return [
                'vendeg_nev'        => optional($k->vendeg)->nev,
                'felszereles_nev'   => optional($k->felszereles)->nev,
                'kategoria_nev'     => optional($k->felszereles?->kategoria)->nev,
                'kategoria_kep'     => optional($k->felszereles?->kategoria)->kep,
                'kolcsonzes_datum'  => $k->created_at,
                'idotartam'         => $k->idotartam,
            ];
        });
        

        return response()->json($kolcsonzesek);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(kolcsonzes $kolcsonzes)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, kolcsonzes $kolcsonzes)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(kolcsonzes $kolcsonzes)
    {
        //
    }
}

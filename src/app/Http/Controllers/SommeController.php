<?php

namespace App\Http\Controllers;

class SommeController extends Controller
{
    public function index($x, $y)
    {
        $resultat = $x + $y;

        return view('somme', [
            'x' => $x,
            'y' => $y,
            'resultat' => $resultat
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Services\PrevisionStockService;

class PrevisionStockController extends Controller
{
    /**
     * Analyse intelligente des risques de rupture.
     */
    public function index(PrevisionStockService $service)
    {
        $analyse = $service->analyser();

        return response()->json([

            'message' =>
                'Analyse intelligente du stock effectuée avec succès',

            'resume' =>
                $analyse['resume'],

            'previsions' =>
                $analyse['previsions'],

        ]);
    }
}

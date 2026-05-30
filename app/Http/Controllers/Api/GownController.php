<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gown;

class GownController extends Controller
{
    /**
     * Display a listing of all gowns for FlutterFlow
     * GET /api/gowns
     */
    public function index()
    {
        $gowns = Gown::all()->map(function ($gown) {
            $gown->image_url = $gown->resolvedImageUrl();

            return $gown;
        });

        return response()->json([
            'success' => true,
            'gowns' => $gowns,
        ]);
    }

    /**
     * Display the specified gown
     * GET /api/gowns/{id}
     */
    public function show(Gown $gown)
    {
        $gown->image_url = $gown->resolvedImageUrl();

        return response()->json([
            'success' => true,
            'gown' => $gown,
        ]);
    }
}

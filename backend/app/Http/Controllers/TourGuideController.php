<?php

namespace App\Http\Controllers;

use App\Models\TourGuide;
use Illuminate\Http\Request;

class TourGuideController extends Controller
{
    public function index()
    {
        return response()->json([
            'guides' => TourGuide::all()
        ]);
    }
}

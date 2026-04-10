<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::query();
        
        if ($request->has('limit')) {
            $query->limit($request->get('limit'));
        }

        return response()->json([
            'destinations' => $query->get()
        ]);
    }

    public function show($slug)
    {
        $destination = Destination::where('slug', $slug)->firstOrFail();
        return response()->json($destination);
    }
}

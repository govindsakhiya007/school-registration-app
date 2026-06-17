<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\State;
use App\Models\City;

class CountryController extends Controller
{
    /**
     * Get states by country
     */
    public function getCountryStates($id)
    {
        $states = State::where('country_id', $id)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $states
        ]);
    }

    /**
     * Get cities by state
     */
    public function getStateCities($id)
    {
        $cities = City::where('state_id', $id)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $cities
        ]);
    }
}

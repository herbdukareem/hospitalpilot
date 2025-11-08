<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Get all active countries
     */
    public function index()
    {
        $countries = Country::active()
            ->orderBy('name')
            ->get()
            ->map(fn($country) => [
                'id' => $country->id,
                'name' => $country->name,
                'code' => $country->code,
                'iso_code' => $country->iso_code,
                'phone_code' => $country->phone_code,
                'currency_code' => $country->currency_code,
            ]);

        return response()->json([
            'success' => true,
            'data' => $countries,
        ]);
    }

    /**
     * Get states for a specific country
     */
    public function getStates($countryId)
    {
        $country = Country::find($countryId);

        if (!$country) {
            return response()->json([
                'success' => false,
                'message' => 'Country not found',
            ], 404);
        }

        $states = State::where('country_id', $countryId)
            ->active()
            ->orderBy('name')
            ->get()
            ->map(fn($state) => [
                'id' => $state->id,
                'name' => $state->name,
                'code' => $state->code,
            ]);

        return response()->json([
            'success' => true,
            'data' => $states,
        ]);
    }

    /**
     * Get single country with states
     */
    public function show($id)
    {
        $country = Country::with('states')
            ->find($id);

        if (!$country) {
            return response()->json([
                'success' => false,
                'message' => 'Country not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $country->id,
                'name' => $country->name,
                'code' => $country->code,
                'iso_code' => $country->iso_code,
                'phone_code' => $country->phone_code,
                'currency_code' => $country->currency_code,
                'states' => $country->states->map(fn($state) => [
                    'id' => $state->id,
                    'name' => $state->name,
                    'code' => $state->code,
                ]),
            ],
        ]);
    }
}


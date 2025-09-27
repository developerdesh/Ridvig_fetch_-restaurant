<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RestaurantController extends Controller
{
    public function index()
    {
        return view('restaurants.index');
    }

    public function fetch(Request $request)
    {
        $request->validate([
            'city' => 'required|string|max:255',
        ]);

        $city = $request->input('city');

        // Step 1: Get city Lat/Lng from Nominatim
        $geoResponse = Http::withoutVerifying()
            ->withHeaders([
                'User-Agent' => 'MyLaravelApp/1.0 (contact@mydomain.com)' // use a real email
            ])
            ->get("https://nominatim.openstreetmap.org/search", [
                'q' => $city,
                'format' => 'json',
                'limit' => 1
            ]);

        $geoData = $geoResponse->json();

        if (empty($geoData)) {
            return back()->withErrors(['city' => 'City not found.']);
        }

        $lat = $geoData[0]['lat'];
        $lng = $geoData[0]['lon'];

        // Step 2: Get restaurants from Overpass API
        $query = '
            [out:json];
            node["amenity"="restaurant"](around:5000,' . $lat . ',' . $lng . ');
            out 10;
        ';

        $placesResponse = Http::withoutVerifying()
            ->withBody($query, 'text/plain')
            ->post("https://overpass-api.de/api/interpreter");

            $restaurants = collect($placesResponse->json()['elements'] ?? []);

            $restaurants = $restaurants->map(function ($r) use ($city) {
                $tags = $r['tags'] ?? [];
            
                $addressParts = [
                    $tags['addr:housenumber'] ?? '',
                    $tags['addr:street'] ?? '',
                    $tags['addr:city'] ?? $city,
                    $tags['addr:postcode'] ?? ''
                ];
                $address = implode(' ', array_filter($addressParts));
            
                // Fallback if address is empty
                if (empty($address)) {
                    $address = ($tags['name'] ?? 'Unknown') . ', ' . $city;
                }
            
                return [
                    'name' => $tags['name'] ?? 'Unknown',
                    'address' => $address,
                    'rating' => 'N/A (OSM doesn’t provide ratings)',
                    'lat' => $r['lat'],   // Use the restaurant's lat
                    'lon' => $r['lon'],   // Use the restaurant's lon
                ];
            });
            

        return view('restaurants.index', compact('restaurants', 'city'));
    }
}
<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class ReverseGeocode
{
    public static function fromLatLng(?string $latlng): ?string
    {
        if (!$latlng) {
            return null;
        }

        [$lat, $lon] = explode(',', $latlng);

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'TransmafApp/1.0 (admin@transmaf.local)'
            ])->get('https://nominatim.openstreetmap.org/reverse', [
                'format' => 'json',
                'lat' => trim($lat),
                'lon' => trim($lon),
                'zoom' => 18,
                'accept-language' => 'id',
            ]);

            return $response->json('display_name');
        } catch (\Exception $e) {
            return null;
        }
    }
}

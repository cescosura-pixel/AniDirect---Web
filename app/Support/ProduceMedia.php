<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProduceMedia
{
    /**
     * More specific phrases (like "sweet potato") come first so "potato" does not match early.
     */
    private const KEYWORDS = [
        // Root Crops
        'sweet potato'   => 'sweet-potato.jpg',
        'camote'         => 'sweet-potato.jpg',
        'potato'         => 'potato.jpg',
        'cassava'        => 'cassava.jpg',
        'kamoteng kahoy' => 'cassava.jpg',
        'taro'           => 'taro.jpg',
        'gabi'           => 'taro.jpg',
        'radish'         => 'radish.jpg',

        // Fruits
        'mango'          => 'mango.jpg',
        'banana'         => 'banana.jpg',
        'saging'         => 'banana.jpg',
        'pineapple'      => 'pineapple.jpg',
        'papaya'         => 'papaya.jpg',
        'calamansi'      => 'calamansi.jpg',
        'watermelon'     => 'watermelon.jpg',

        // Vegetables
        'cabbage'        => 'cabbage.jpg',
        'carrot'         => 'carrot.jpg',
        'tomato'         => 'tomato.jpg',
        'eggplant'       => 'eggplant.jpg',
        'talong'         => 'eggplant.jpg',
        'squash'         => 'squash.jpg',
        'kalabasa'       => 'squash.jpg',
        'onion'          => 'onion.jpg',
        'garlic'         => 'garlic.jpg',
        'pechay'         => 'pechay.jpg',
        'kangkong'       => 'kangkong.jpg',
        'okra'           => 'okra.jpg',
    ];

    private const CATEGORY_FALLBACKS = [
        'Root Crops' => 'root-crops.jpg',
        'Fruits'     => 'fruits.jpg',
        'Vegetables' => 'vegetables.jpg',
    ];

    public static function imageUrl(string $name, string $category, ?string $photoPath = null): string
    {
        if (!empty($photoPath) && Storage::disk('public')->exists($photoPath)) {
            return Storage::disk('public')->url($photoPath);
        }

        $haystack = Str::lower(trim($name));

        foreach (self::KEYWORDS as $keyword => $file) {
            if (str_contains($haystack, $keyword)) {
                $path = 'images/produce/' . $file;
                if (file_exists(public_path($path))) {
                    return asset($path);
                }
            }
        }

        $fallbackFile = self::CATEGORY_FALLBACKS[$category] ?? 'vegetables.jpg';
        $fallbackPath = 'images/produce/' . $fallbackFile;

        if (file_exists(public_path($fallbackPath))) {
            return asset($fallbackPath);
        }

        return asset('images/produce/vegetables.jpg');
    }
}
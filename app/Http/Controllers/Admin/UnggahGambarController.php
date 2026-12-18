<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UnggahGambarController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'gambar' => ['required', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
        ]);

        $path = $request->file('gambar')->store('konten', 'public');

        return response()->json(['url' => '/storage/'.$path]);
    }
}
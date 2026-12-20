<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentImageController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:5120'],
        ]);

        $path = $validated['file']->store('content-images', 'public');

        return response()->json(['location' => url(Storage::disk('public')->url($path))]);
    }
}

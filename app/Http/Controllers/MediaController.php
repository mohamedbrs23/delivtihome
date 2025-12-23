<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class MediaController extends Controller
{
    public function show($path)
    {
        if (!Storage::exists($path)) {
            abort(404);
        }

        return response()->file(
            Storage::path($path),
            ['Content-Type' => mime_content_type(Storage::path($path))]
        );
    }
}

<?php

namespace App\Http\Controllers\Image;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SvgViewerController extends Controller
{
    public function index(Request $request): Response
    {
        // $path = "https://appwrite.autoges.eu/v1/storage/buckets/675c320aca2aa8ab2deb/files/675cb9e887f2ab47ffef/view?project=67584a07001a5e5f4043";
        $path = $request->path;
        if(empty($path)){
            return response("", 404);
        }

        $file = file_get_contents($path);
        $response = new Response($file, 200);
        $response->header('Content-Type', 'image/svg+xml');

        return $response;
    }
}

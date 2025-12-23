<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\AppVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AppVersionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = AppVersion::with('app')->latest();

        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('version_name', 'like', "%{$searchTerm}%")
                  ->orWhere('platform', 'like', "%{$searchTerm}%")
                  ->orWhereHas('app', function ($appQuery) use ($searchTerm) {
                      $appQuery->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }

        $versions = $query->paginate($request->get('per_page', 15));

        return response()->json($versions);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'app_id' => 'required|exists:apps,id',
            'platform' => ['required', Rule::in(['android', 'ios', 'windows', 'linux', 'web', 'macos'])],
            'version_name' => 'required|string|max:255',
            'version_code' => 'required|integer',
            'release_notes' => 'nullable|string',
            'force_update' => 'required',
            'release_date' => 'required|date',
        ];

        // Validar 'store_url' como archivo o como URL
        if ($request->hasFile('store_url')) {
            // Si es un archivo, aplicamos reglas de validación para archivos.
            // Puedes ajustar los mimes y el tamaño máximo según tus necesidades.
            $rules['store_url'] = 'required|file|mimes:apk,ipa,exe,dmg,zip|max:2048000'; // max 2048MB (2GB)
        } else {
            // Si no, validamos como una URL.
            $rules['store_url'] = 'nullable|url|max:255';
        }

        $validatedData = $request->validate($rules);

        // Si se subió un archivo, lo guardamos y actualizamos el campo 'store_url' con la ruta.
        if ($request->hasFile('store_url')) {
            $file = $request->file('store_url');
            // Generamos un nombre único pero conservamos la extensión original del cliente (.ipa, .apk, etc.)
            $filename = Str::random(40).'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('app_versions', $filename, 'public');
            $validatedData['store_url'] = Storage::url($path);
        }

        $version = AppVersion::create($validatedData);

        return response()->json($version->load('app'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(AppVersion $appVersion)
    {
        return response()->json($appVersion->load('app'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AppVersion $appVersion)
    {
        $rules = [
            'app_id' => ['sometimes', 'required', 'exists:apps,id'],
            'platform' => ['sometimes', 'required', Rule::in(['android', 'ios', 'windows', 'linux', 'web', 'macos'])],
            'version_name' => 'sometimes|required|string|max:255',
            'version_code' => 'sometimes|required|integer',
            'release_notes' => 'nullable|string',
            'force_update' => 'sometimes|required|boolean',
            'release_date' => 'sometimes|required|date',
        ];

        // Similar to store, handle file upload or URL for update
        if ($request->hasFile('store_url')) {
            $rules['store_url'] = 'sometimes|required|file|mimes:apk,ipa,exe,dmg,zip|max:2048000'; // max 2048MB (2GB)
        } else {
            $rules['store_url'] = 'sometimes|nullable|url|max:255';
        }

        $validatedData = $request->validate($rules);

        // If a new file is uploaded, delete the old one and store the new one.
        if ($request->hasFile('store_url')) {
            // Delete old file if it exists and is a local file
            if ($appVersion->store_url && Str::startsWith($appVersion->store_url, '/storage/')) {
                Storage::disk('public')->delete(Str::after($appVersion->store_url, '/storage/'));
            }

            $file = $request->file('store_url');
            // Generamos un nombre único pero conservamos la extensión original del cliente (.ipa, .apk, etc.)
            $filename = Str::random(40).'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('app_versions', $filename, 'public');
            $validatedData['store_url'] = Storage::url($path);
        }

        $appVersion->update($validatedData);

        return response()->json($appVersion->load('app'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AppVersion $appVersion)
    {
        $storeUrl = $appVersion->store_url;

        // Check if store_url is not null and is a local file path.
        // The store() method saves it as Storage::url($path), which results in a URL like '/storage/app_versions/file.apk'.
        if ($storeUrl && Str::startsWith($storeUrl, '/storage/')) {
            // Convert the public URL path back to a storage path.
            // e.g., /storage/app_versions/file.apk -> app_versions/file.apk
            $filePath = Str::after($storeUrl, '/storage/');

            // Delete the file from the 'public' disk.
            Storage::disk('public')->delete($filePath);
        }

        $appVersion->delete();

        return response()->json(null, 204);
    }

    /**
     * Store a newly created App in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeApp(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:apps,name',
            'description' => 'nullable|string',
        ]);

        $app = App::create($validatedData);

        return response()->json($app, 201);
    }

    /**
     * Get a list of all apps with their id and name.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAppList()
    {
        $apps = App::select('id', 'name')->get();
        return response()->json($apps);
    }

    /**
     * Download the app file or redirect to store URL.
     *
     * @param AppVersion $appVersion
     * @return \Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function download(AppVersion $appVersion)
    {
        // Si es una URL de tienda, devolver la URL para redirección
        if ($appVersion->store_url && (Str::startsWith($appVersion->store_url, 'http://') || Str::startsWith($appVersion->store_url, 'https://'))) {
            return response()->json([
                'type' => 'redirect',
                'url' => $appVersion->store_url
            ]);
        }

        // Si es un archivo local, descargarlo
        if ($appVersion->store_url && Str::startsWith($appVersion->store_url, '/storage/')) {
            $filePath = Str::after($appVersion->store_url, '/storage/');

            if (Storage::disk('public')->exists($filePath)) {
                $fileName = basename($filePath);
                return Storage::disk('public')->download($filePath, $fileName);
            }
        }

        return response()->json(['error' => 'File not found'], 404);
    }

}

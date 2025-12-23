<?php

namespace App\Http\Controllers\Universal;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\SocialMediaRequest;
use App\Models\SocialMedia;
use Illuminate\Http\Request;

class SocialMediaController extends CrudAbstract
{
    public function __construct()
    {
        parent::__construct();
        $this->middleware('auth:sanctum')->only(['store', 'storeAll', 'update', 'destroy']);
    }
    public array $filter = [
        'id',
        'name',
        'url',
        'icon',
        'is_active',
    ];

    public function index(PaginateRequest $request)
    {
        return $this->parentIndex($request);
    }

    public function show(SocialMedia $socialMedia)
    {
        return $this->parentShow($socialMedia);
    }

    public function store(SocialMediaRequest $request)
    {
        return $this->parentStore($request);
    }

    public function storeAll(PaginateRequest $request)
    {
        $this->authorizeSuperAdmin();

        $data = $request->only(['facebook', 'x', 'instagram', 'linkedin', 'youtube', 'tiktok']);

        foreach ($data as $name => $url) {
            SocialMedia::updateOrCreate(
                ['name' => $name],
                ['url' => $url]
            );
        }

        return response()->json(['message' => 'Social media records updated successfully.']);

    }

    public function update(SocialMediaRequest $request, SocialMedia $socialMedia)
    {
        $this->authorizeSuperAdmin();
        return $this->parentUpdate($request, $socialMedia);
    }

    public function destroy(SocialMedia $socialMedia)
    {
        return $this->parentDestroy(null, $socialMedia);
    }

    public function listLogic()
    {
        $this->row = SocialMedia::all();
        return $this->row;
    }

    public function storeLogic()
    {
        $this->row = SocialMedia::create($this->request->validated());
        return $this->row;
    }

}

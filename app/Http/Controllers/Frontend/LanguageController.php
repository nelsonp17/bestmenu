<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Requests\PaginateRequest;
use App\Http\Resources\LanguageResource;
use App\Models\Language;
use App\Services\LanguageService;
use Exception;
use App\Http\Controllers\Controller;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LanguageController extends Controller
{
    private LanguageService $languageService;

    public function __construct(LanguageService $languageService)
    {
        $this->languageService = $languageService;
    }

    public function index(PaginateRequest $request) : \Illuminate\Http\Response | \Illuminate\Http\Resources\Json\AnonymousResourceCollection | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory {
        try {
            return LanguageResource::collection($this->languageService->list($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function show($language) : \Illuminate\Http\Response | LanguageResource | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory {
        if($language == 1){
            $language = Language::first();
        }else{
            $language = Language::find($language);
        }
        try {
            return new LanguageResource($language);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function getUserLanguage() {
        try {
            $user = Auth::user();
            $languageId = SettingController::get('user'.'.'.$user->id, 'language');

            if($languageId == 1){
                $language = Language::first();
            }else{
                $language = Language::findOrFail($languageId);
            }

            return new LanguageResource($language);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

     public function setUserLanguage(Language $language)
    {
        try {
            $user = Auth::user();
            return DB::transaction(function () use ($language, $user) {
                //Si el usuario no tiene un idioma configurado, se le asigna el idioma seleccionado
                SettingController::set('user'.'.'.$user->id, 'language', $language->id);
                return new LanguageResource($language);
            });


        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);

        }
    }
}

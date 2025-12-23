<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Mockery\Exception;

//class Controller extends ControllerBase
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function __construct()
    {

    }

    protected function authorizeSuperAdmin(): void
    {
        try{
            //Auth::attempt(['email' => 'admin@example.com', 'password' => '1234567b']);
//            if(Auth::guard('Central')->check()){
//                $user = Auth::guard('Central')->user();
//                if ($user->type_user == 'central_user') {
//                    return;
//                }
//            }
            if($user = Auth::user()){
                if ($user->type_user == 'central_user') {
                    return;
                }
            }
            abort(403, 'Unauthorized action.');
        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            throw new Exception($exception->getMessage(), 403);
        }
    }

}

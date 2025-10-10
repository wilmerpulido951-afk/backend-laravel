<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Auth\LoginHistoryService;



class LoginHistoryController extends Controller
{
    public function __construct(LoginHistoryService $loginHistoryService)
    {
        $this->loginHistoryService = $loginHistoryService;
    }




    public function index()
    {
    

        // El controlador da formato a la respuesta
        return response()->json($this->loginHistoryService->getAll());
        
    }
}

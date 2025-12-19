<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;

class BaseAdminController extends Controller
{
    public function __construct()
    {
        $allowedRoutes = [
            'admin.login',
            'admin.login.submit'
        ];

        if (in_array(Route::currentRouteName(), $allowedRoutes)) {
            return;
        }

        if (!session()->has('admin_logged')) {
            redirect()->route('admin.login')->send();
        }
    }
}

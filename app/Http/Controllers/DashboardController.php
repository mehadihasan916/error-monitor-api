<?php

namespace App\Http\Controllers;

use App\Models\ErrorLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $errors = ErrorLog::latest()->get();




        return view('dashboard', [
            'logs' => $errors,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ErrorLog;
use App\Models\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Exceptions;

class ErrorLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required | string',
            'url' => 'nullable|string',
            'message' => 'nullable|string',
            'exception' => 'required|string'
        ]);

        $key = Key::where('key', $request->key)->first();

        if (!$key) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid key provided.',
            ], 404);
        }


        try {
            ErrorLog::create([
                'url' => $request->url,
                'message' => $request->message,
                'exception' => $request->exception,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Error log created successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create error log.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}

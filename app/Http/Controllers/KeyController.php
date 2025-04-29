<?php

namespace App\Http\Controllers;

use App\Models\Key;
use Illuminate\Http\Request;

class KeyController extends Controller
{
    public function index()
    {
        $keys = Key::latest()->get();
        return view('key.index', compact('keys'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required | string',
        ]);

        Key::create([
            'name' => $request->name,
            'key' => hash('sha256', str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ' . microtime())),
        ]);

        flash()->option('position', 'bottom-center')->addSuccess('Key created successfully!');
        return redirect()->back();
    }

    public function destroy(Key $key)
    {
        $key->delete();
        flash()->option('position', 'bottom-center')->addWarning('Key deleted successfully!');
        return redirect()->back();
    }
}

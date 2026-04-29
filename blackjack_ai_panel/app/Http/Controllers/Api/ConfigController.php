<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class ConfigController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'openai_api_key' => Setting::get('openai_api_key', env('OPENAI_API_KEY')),
            'features' => [
                'ai_enabled' => true,
            ]
        ]);
    }
}

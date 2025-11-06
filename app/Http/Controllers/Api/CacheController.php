<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CacheController extends Controller
{
    public function refreshKey(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string'
        ]);

        // نقطة ربط مع البوت لمسح كاش مفتاح محدد في Postgres (اختياري عبر /events)
        return response()->json(['refreshed' => true, 'key' => $data['key']]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ParentController extends Controller
{
    public function show(int $id)
    {
        $parent = DB::table('users')
            ->where('id', $id)
            ->where('role', 'parent')
            ->first();

        if (!$parent) {
            return response()->json(['error' => 'Not found'], 404);
        }
        return response()->json($parent);
    }
}

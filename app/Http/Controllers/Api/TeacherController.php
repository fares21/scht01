<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function show(int $id)
    {
        $teacher = DB::table('users')
            ->where('id', $id)
            ->where('role', 'teacher')
            ->first();

        if (!$teacher) {
            return response()->json(['error' => 'Not found'], 404);
        }
        return response()->json($teacher);
    }
}

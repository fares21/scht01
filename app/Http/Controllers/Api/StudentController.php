<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function show(int $id)
    {
        $student = DB::table('users')
            ->where('id', $id)
            ->where('role', 'student')
            ->first();

        if (!$student) {
            return response()->json(['error' => 'Not found'], 404);
        }
        return response()->json($student);
    }
}

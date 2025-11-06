<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function listByStudent(int $studentId)
    {
        $items = DB::table('attendance')
            ->where('student_id', $studentId)
            ->orderByDesc('date')
            ->get(['date','status','notes']);

        return response()->json([
            'student_id' => $studentId,
            'items' => $items,
            'fetched_at' => now()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|integer|exists:users,id',
            'class_id'   => 'required|integer|exists:classes,id',
            'date'       => 'required|date',
            'status'     => 'required|in:present,absent,late',
            'notes'      => 'nullable|string|max:255'
        ]);

        DB::table('attendance')->insert(array_merge($data, [
            'created_at' => now(),
            'updated_at' => now()
        ]));

        return response()->json(['ok' => true]);
    }
}

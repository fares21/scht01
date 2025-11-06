<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GradeController extends Controller
{
    public function listByStudent(int $studentId)
    {
        $grades = DB::table('grades as g')
            ->join('subjects as s', 's.id', '=', 'g.subject_id')
            ->where('g.student_id', $studentId)
            ->orderByDesc('g.published_at')
            ->get(['g.exam_name','g.score','g.max_score','g.published_at','s.name as subject']);

        return response()->json([
            'student_id' => $studentId,
            'grades' => $grades,
            'fetched_at' => now(),
            'ttl_days' => (int)env('CACHE_TTL_DAYS', 7)
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|integer|exists:users,id',
            'subject_id' => 'required|integer|exists:subjects,id',
            'exam_name'  => 'required|string|max:120',
            'score'      => 'required|numeric|min:0',
            'max_score'  => 'nullable|numeric|min:1',
            'published_at' => 'nullable|date'
        ]);

        $data['max_score'] = $data['max_score'] ?? 20;
        DB::table('grades')->insert(array_merge($data, [
            'created_at' => now(),
            'updated_at' => now()
        ]));

        return response()->json(['ok' => true]);
    }
}

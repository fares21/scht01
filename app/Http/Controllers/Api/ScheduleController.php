<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    public function byClass(Request $req, int $classId)
    {
        $rows = DB::table('schedules as s')
            ->join('subjects as sub', 'sub.id', '=', 's.subject_id')
            ->join('users as u', 'u.id', '=', 's.teacher_id')
            ->select(
                's.day_of_week',
                's.start_time',
                's.end_time',
                'sub.name as subject',
                'u.name as teacher'
            )
            ->where('s.class_id', $classId)
            ->orderBy('s.day_of_week')
            ->orderBy('s.start_time')
            ->get();

        $items = $rows->map(fn($r) => [
            'day' => (int)$r->day_of_week,
            'subject' => $r->subject,
            'teacher' => $r->teacher,
            'start' => $r->start_time,
            'end' => $r->end_time,
        ]);

        return response()->json([
            'class_id' => $classId,
            'items' => $items,
            'fetched_at' => now()
        ]);
    }
}

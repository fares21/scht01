<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class BotController extends Controller
{
    public function updateSettings(Request $req)
    {
        $data = $req->validate([
            'key' => 'required|string|max:120',
            'value' => 'required'
        ]);

        DB::table('bot_settings')->updateOrInsert(
            ['key' => $data['key']],
            ['value_json' => json_encode($data['value']), 'updated_at' => now()]
        );

        return response()->json(['ok' => true]);
    }

    public function queueNotification(Request $req)
    {
        $payload = $req->validate([
            'type' => 'required|string|max:50',
            'target' => 'required|array',
            'message' => 'required|string|max:4096'
        ]);

        // ادفع للإشعارات داخلياً، وسيقوم عامل خارجي بسحبها أو يرسلها البوت عبر endpoint /events
        DB::table('notifications')->insert([
            'type' => $payload['type'],
            'payload_json' => json_encode($payload),
            'status' => 'queued',
            'scheduled_at' => now(),
            'sent_at' => null,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // خيار بديل: إرسال مباشر إلى خدمة البوت (إن تم ضبط BOT_URL في .env)
        $botUrl = rtrim(env('BOT_URL', ''), '/');
        if ($botUrl) {
            try {
                $jwt = \Firebase\JWT\JWT::encode(
                    ['sub' => 'admin-app', 'iat' => time(), 'exp' => time() + 600],
                    env('JWT_SECRET'),
                    'HS256'
                );
                Http::withToken($jwt)->post($botUrl . '/events', $payload);
            } catch (\Throwable $e) {
                // تخطّي الخطأ، لدينا صف انتظار داخلي أيضاً
            }
        }

        return response()->json(['queued' => true]);
    }
}

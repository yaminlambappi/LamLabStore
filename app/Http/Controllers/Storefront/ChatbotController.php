<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Support\LamLabChatbot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

class ChatbotController extends Controller
{
    public function __invoke(Request $request, LamLabChatbot $chatbot): JsonResponse
    {
        if (! LamLabChatbot::enabled()) {
            return $this->respond(LamLabChatbot::UNAVAILABLE, 503);
        }

        $data = $request->validate(['message' => ['required', 'string', 'max:300']]);
        $key = 'storefront:chatbot:ip:' . hash('sha256', (string) $request->ip());

        $withinIpLimit = Cache::lock($key . ':lock', 30)->get(function () use ($key) {
            if (RateLimiter::tooManyAttempts($key, 10)) {
                return false;
            }

            RateLimiter::hit($key, 600);

            return true;
        });

        if (! $withinIpLimit) {
            return $this->respond('You’ve reached the demo’s message limit. Please try again in a few minutes or send a project inquiry.', 429);
        }

        $day = today()->toDateString();
        DB::table('chatbot_daily_usage')->insertOrIgnore(['day' => $day]);

        // The conditional update reserves one call even when PHP workers run concurrently.
        $reserved = DB::table('chatbot_daily_usage')
            ->where('day', $day)
            ->where('messages', '<', config('storefront_launch.chatbot.daily_cap'))
            ->increment('messages');

        if (! $reserved) {
            return $this->respond('The demo has reached today’s message limit. Send a project inquiry or check back tomorrow.', 429);
        }

        $reply = $chatbot->reply($data['message']);

        return $reply === null ? $this->respond(LamLabChatbot::UNAVAILABLE, 503) : $this->respond($reply);
    }

    private function respond(string $message, int $status = 200): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'start_url' => route('storefront.inquiry'),
        ], $status, ['Cache-Control' => 'no-store']);
    }
}

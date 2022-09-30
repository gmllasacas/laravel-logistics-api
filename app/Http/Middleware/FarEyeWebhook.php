<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FarEyeWebhook
{
    /**
     * Webhook JSON payload
     */
    protected $content;

    /**
     * Header Signature
     */
    protected $signature;

    /**
     * Webhook Secret
     */
    protected $secret;

    /**
     * FarEyeWebhook constructor.
     * @param Request $request
     */
    public function __construct(Request $request)
    {
        $this->content = $request->getContent();
        $this->signature = $request->header('X-FE-Signature');
        $this->secret = config('app.fareye_webhook_secret');
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $guard = null)
    {
        if (!is_string($this->secret) || $this->secret === '' || !is_string($this->signature) || $this->signature === '') {
            Log::warning('FarEye Webhook HMAC fail: missing secret or signature header.');
            return response()->json(['message' => 'Access Forbidden'], 401);
        }

        $hash = hash_hmac('sha256', $this->content, $this->secret);

        if (!hash_equals($hash, $this->signature)) {
            Log::warning('FarEye Webhook HMAC fail: invalid signature.');
            return response()->json(['message' => 'Access Forbidden'], 401);
        }

        return $next($request);
    }
}

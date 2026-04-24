<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogApiRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->attributes->set('request_start_time', microtime(true));

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        $startTime = $request->attributes->get('request_start_time');
        $responseTimeMs = $startTime ? round((microtime(true) - $startTime) * 1000) : null;

        $statusCode = $response->getStatusCode();
        $isError = $statusCode >= 400;

        $properties = [
            'method' => $request->method(),
            'path' => $request->path(),
            'status_code' => $statusCode,
            'response_time_ms' => $responseTimeMs,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ];

        // Capture sanitized request body
        $body = $this->sanitizeBody($request->all());
        if (!empty($body)) {
            $encoded = json_encode($body);
            $properties['request_body'] = strlen($encoded) > 2048
                ? json_decode(mb_substr($encoded, 0, 2048), true) ?? '[truncated]'
                : $body;
        }

        // Capture error message from JSON response
        if ($isError) {
            $content = $response->getContent();
            $decoded = json_decode($content, true);
            if (isset($decoded['message'])) {
                $properties['error_message'] = mb_substr($decoded['message'], 0, 500);
            }
        }

        $logger = activity('api')
            ->withProperties($properties)
            ->event($isError ? 'error' : 'request');

        $user = auth('api')->user() ?? auth()->user();
        if ($user) {
            $logger->causedBy($user);
        }

        $logger->log("{$request->method()} /{$request->path()} → {$statusCode}");
    }

    private function sanitizeBody(array $body): array
    {
        $sensitiveKeys = ['password', 'password_confirmation', 'token', 'id_token'];

        foreach ($sensitiveKeys as $key) {
            if (array_key_exists($key, $body)) {
                $body[$key] = '***';
            }
        }

        return $body;
    }
}

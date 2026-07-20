<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\VisitorLog;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Track only successful GET requests, ignoring admin, ajax, and internal routes
        if ($request->isMethod('GET') 
            && !$request->ajax() 
            && !$request->wantsJson() 
            && !str_starts_with($request->path(), 'admin')
            && !str_starts_with($request->path(), 'jodit')
            && !str_starts_with($request->path(), 'cookie-consent')
        ) {
            try {
                $userAgent = $request->userAgent();
                
                VisitorLog::create([
                    'session_id' => $request->session()->getId(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $userAgent,
                    'url' => $request->fullUrl(),
                    'path' => '/' . $request->path(),
                    'referer' => $request->headers->get('referer'),
                    'device_type' => $this->getDeviceType($userAgent),
                    'browser' => $this->getBrowser($userAgent),
                    'platform' => $this->getPlatform($userAgent),
                ]);
            } catch (\Exception $e) {
                // Fail silently so database errors don't crash the website
                logger()->error('Visitor logging failed: ' . $e->getMessage());
            }
        }

        return $response;
    }

    /**
     * Determine device type from user agent string.
     */
    private function getDeviceType($userAgent)
    {
        if (!$userAgent) return 'Desktop';
        $userAgent = strtolower($userAgent);
        if (strpos($userAgent, 'tablet') !== false || strpos($userAgent, 'ipad') !== false) {
            return 'Tablet';
        }
        if (strpos($userAgent, 'mobile') !== false || strpos($userAgent, 'phone') !== false || strpos($userAgent, 'iphone') !== false || strpos($userAgent, 'android') !== false) {
            return 'Mobile';
        }
        return 'Desktop';
    }

    /**
     * Determine browser from user agent string.
     */
    private function getBrowser($userAgent)
    {
        if (!$userAgent) return 'Other';
        $userAgent = strtolower($userAgent);
        if (strpos($userAgent, 'opera') !== false || strpos($userAgent, 'opr') !== false) {
            return 'Opera';
        }
        if (strpos($userAgent, 'edge') !== false || strpos($userAgent, 'edg') !== false) {
            return 'Edge';
        }
        if (strpos($userAgent, 'chrome') !== false) {
            return 'Chrome';
        }
        if (strpos($userAgent, 'safari') !== false) {
            return 'Safari';
        }
        if (strpos($userAgent, 'firefox') !== false) {
            return 'Firefox';
        }
        return 'Other';
    }

    /**
     * Determine operating system from user agent string.
     */
    private function getPlatform($userAgent)
    {
        if (!$userAgent) return 'Other';
        $userAgent = strtolower($userAgent);
        if (strpos($userAgent, 'windows') !== false) {
            return 'Windows';
        }
        if (strpos($userAgent, 'macintosh') !== false || strpos($userAgent, 'mac os') !== false) {
            return 'macOS';
        }
        if (strpos($userAgent, 'linux') !== false) {
            return 'Linux';
        }
        if (strpos($userAgent, 'iphone') !== false || strpos($userAgent, 'ipad') !== false || strpos($userAgent, 'ipod') !== false) {
            return 'iOS';
        }
        if (strpos($userAgent, 'android') !== false) {
            return 'Android';
        }
        return 'Other';
    }
}

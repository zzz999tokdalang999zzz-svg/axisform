<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OptimizeResponse
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only optimize HTML responses
        if ($this->isHtml($response)) {
            $content = $response->getContent();
            
            // Minify HTML (simple version)
            if (config('app.env') === 'production') {
                $content = $this->minifyHtml($content);
            }
            
            $response->setContent($content);
            
            // Add performance headers
            $response->headers->set('X-Content-Type-Options', 'nosniff');
            $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
            $response->headers->set('X-XSS-Protection', '1; mode=block');
            
            // Add compression hint
            if (!$response->headers->has('Content-Encoding')) {
                $response->headers->set('Vary', 'Accept-Encoding');
            }
        }

        return $response;
    }

    /**
     * Check if response is HTML
     */
    private function isHtml(Response $response): bool
    {
        $contentType = $response->headers->get('Content-Type', '');
        return str_contains($contentType, 'text/html');
    }

    /**
     * Minify HTML content
     */
    private function minifyHtml(string $html): string
    {
        // Remove comments (but keep IE conditional comments)
        $html = preg_replace('/<!--(?!\[if\s).*?-->/s', '', $html);
        
        // Remove whitespace between HTML tags
        $html = preg_replace('/>\s+</', '><', $html);
        
        // Remove extra whitespace
        $html = preg_replace('/\s+/', ' ', $html);
        
        return trim($html);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CleanInputMiddleware
{
    /**
     * Handle an incoming request.
     *
     * This middleware automatically cleans incoming request input data for
     * POST, PUT, and PATCH requests by:
     * 1. Stripping all HTML and PHP tags (preventing XSS attacks).
     * 2. Trimming leading and trailing whitespace from all string values.
     *
     * It recursively processes arrays to ensure all nested input fields are sanitized.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH'])) {
            $input = $request->all();

            array_walk_recursive($input, function (&$input) {
                $input = strip_tags($input);
                $input = trim($input);
            });

            $request->merge($input);
        }

        return $next($request);
    }
}

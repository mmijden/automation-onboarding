<?php

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

if (! function_exists('_protected_html_response')) {
    /**
     * Return an HTML file from the /html directory while preventing traversal.
     */
    function _protected_html_response(string $filename, Request $request): HttpResponse
    {
        $safeFilename = basename($filename);

        if ($safeFilename !== $filename || ! str_ends_with($safeFilename, '.html')) {
            abort(404);
        }

        $authDisabled = filter_var(env('APP_DISABLE_AUTH', false), FILTER_VALIDATE_BOOLEAN);

        if (! $authDisabled
            && $safeFilename !== 'login.html'
            && ! $request->session()->get('portal_authenticated', false)) {
            return response('', 303)->header('Location', '/login');
        }

        $path = base_path('html/' . $safeFilename);

        if (! is_file($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }
}

if (! function_exists('mb_split')) {
    /**
     * Lightweight polyfill for mb_split using preg_split when the mbstring extension is unavailable.
     */
    function mb_split(string $pattern, string $string, int $limit = -1): array|false
    {
        if ($pattern === '') {
            return false;
        }

        $delimited = $pattern;
        $firstChar = $pattern[0];
        $lastChar = $pattern[strlen($pattern) - 1];

        $looksDelimited = strlen($pattern) > 2
            && $firstChar === $lastChar
            && ! ctype_alnum($firstChar)
            && $firstChar !== '\\';

        if (! $looksDelimited) {
            $delimited = '/' . str_replace('/', '\\/', $pattern) . '/u';
        }

        return preg_split($delimited, $string, $limit === -1 ? -1 : $limit);
    }
}

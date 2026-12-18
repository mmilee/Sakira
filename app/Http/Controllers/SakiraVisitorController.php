<?php

namespace App\Http\Controllers;

use App\Services\SakiraVisitorTracker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Cookie;

class SakiraVisitorController extends Controller
{
    public function stats(Request $request, SakiraVisitorTracker $tracker): JsonResponse
    {
        $state = $request->query('state', 'visible');
        $tab = $request->query('tab', 'legacy');
        $sequence = filter_var($request->query('seq', 0), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2147483647]]);
        if (!in_array($state, ['visible', 'hidden', 'leave'], true) || !is_string($tab)
            || ($tab !== 'legacy' && !preg_match('/\A[a-f0-9]{32}\z/', $tab)) || $sequence === false) {
            return $this->json(['available' => false, 'message' => 'Permintaan statistik tidak valid.'], 422);
        }
        $token = $request->cookie('sakira_visit_token');
        $newCookie = !is_string($token) || !preg_match('/\A[a-f0-9]{32}\z/', $token);
        if ($state !== 'visible') {
            return $this->json(['available' => !$newCookie && $tracker->releaseTab($token, $tab, $sequence)]);
        }
        if ($newCookie) {
            $token = bin2hex(random_bytes(16));
        }
        $userId = $request->user()?->getAuthIdentifier();
        $response = $this->json($tracker->recordAndStats($token, $userId === null ? null : (int) $userId, $tab, $sequence));
        if ($newCookie) {
            $response->withCookie(Cookie::create('sakira_visit_token')->withValue($token)
                ->withExpires(time() + 365 * 24 * 60 * 60)->withPath('/')
                ->withSecure($request->isSecure())->withHttpOnly(true)->withSameSite(Cookie::SAMESITE_LAX));
        }
        return $response;
    }

    private function json(array $data, int $status = 200): JsonResponse
    {
        $response = new JsonResponse($data, $status);
        $response->headers->set('Cache-Control', 'private, no-store, max-age=0');
        $response->headers->set('Vary', 'Cookie');
        return $response;
    }
}

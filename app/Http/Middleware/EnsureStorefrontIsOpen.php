<?php

namespace App\Http\Middleware;

use App\Models\StoreSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class EnsureStorefrontIsOpen
{
    public function handle(Request $request, Closure $next): Response
    {
        // Enforce closure on the public storefront even when the owner is logged in.
        // Admin routes are not assigned this middleware, so they remain accessible.
        $settings = StoreSetting::query()->first();
        if (!$settings) {
            return $next($request);
        }

        // Vacation / exceptional closure takes priority over daily business hours.
        if ($settings->storefront_is_closed) {
            if ($settings->storefront_reopens_at && now(config('app.timezone'))->greaterThanOrEqualTo($settings->storefront_reopens_at->copy()->timezone(config('app.timezone')))) {
                $settings->update(['storefront_is_closed' => false, 'storefront_reopens_at' => null]);
            } else {
                return $this->closedResponse($settings, $settings->storefront_reopens_at);
            }
        }

        // Daily schedule is inactive until BOTH times have been entered by the owner.
        if ($settings->storefront_opens_at && $settings->storefront_closes_at) {
            $now = now(config('app.timezone'));
            $open = Carbon::parse($now->toDateString().' '.$settings->storefront_opens_at, config('app.timezone'));
            $close = Carbon::parse($now->toDateString().' '.$settings->storefront_closes_at, config('app.timezone'));
            $current = $now->copy();

            // Supports schedules that pass midnight (for example, opening in the evening).
            if ($close->lessThanOrEqualTo($open)) {
                $isOpen = $current->greaterThanOrEqualTo($open) || $current->lessThan($close);
                $nextOpen = $current->lessThan($close) ? $open->copy()->subDay() : $open->copy()->addDay();
            } else {
                $isOpen = $current->greaterThanOrEqualTo($open) && $current->lessThan($close);
                $nextOpen = $current->lessThan($open) ? $open : $open->copy()->addDay();
            }

            if (!$isOpen) {
                return $this->closedResponse($settings, $nextOpen, 'المحل مغلق حاليًا حسب مواعيد العمل. سنستقبل طلباتكم مرة أخرى في الموعد التالي:');
            }
        }

        return $next($request);
    }

    private function closedResponse(StoreSetting $settings, $reopensAt, ?string $message = null): Response
    {
        return response()->view('store.closed', [
            'settings' => $settings,
            'reopensAt' => $reopensAt,
            'closureMessage' => $message ?? $settings->storefront_closure_message ?? 'نعتذر عن استقبال الطلبات حاليًا.',
        ], 503)->header('Retry-After', '300');
    }
}

<?php

namespace App\Http\Middleware;

use App\Models\Cashier;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();
        $openCashier = null;

        if ($user) {
            $openCashier = Cashier::where('user_id', $user->id)
                ->where('status', 'Abierta')
                ->whereNull('deleted_at')
                ->latest()
                ->first();
        }

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $user ? [
                    'id'     => $user->id,
                    'name'   => $user->name,
                    'email'  => $user->email,
                    'role'   => $user->role,
                    'avatar' => $user->avatar,
                    'person' => $user->person,
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error'   => fn () => $request->session()->get('error'),
                'warning' => fn () => $request->session()->get('warning'),
            ],
            'openCashier' => $openCashier,
            'appName'     => 'ServiRest',
        ]);
    }
}

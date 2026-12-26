<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        return match ($user->role) {
            UserRole::Admin => redirect()->route('admin.dashboard'),

            UserRole::Customer => redirect()->route('customer.dashboard'),
        };
    }
}

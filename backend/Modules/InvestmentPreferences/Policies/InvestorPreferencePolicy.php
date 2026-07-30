<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Policies;

use App\Models\User;
use Modules\InvestmentPreferences\Models\InvestorPreference;

final class InvestorPreferencePolicy
{
    public function viewAny(User $user): bool { return $user->hasRole('investor') && $user->can('investment-preferences.view'); }
    public function view(User $user, InvestorPreference $preference): bool { return $user->id === $preference->user_id && $this->viewAny($user); }
    public function create(User $user): bool { return $user->hasRole('investor') && $user->can('investment-preferences.update'); }
    public function update(User $user, InvestorPreference $preference): bool { return $user->id === $preference->user_id && $user->can('investment-preferences.update'); }
}

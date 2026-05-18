<?php
namespace App\Services;

use App\Models\AccessLink;
use App\Models\User;
use Illuminate\Support\Str;

class AccessLinkService
{
    public function create(User $user): AccessLink
    {
        return AccessLink::create([
            'user_id' => $user->id,
            'token' => Str::uuid(),
            'is_active' => true,
            'expires_at' => now()->addDays(7),
        ]);
    }

    public function regenerate(AccessLink $link): AccessLink
    {
        $link->update([
            'token' => Str::uuid(),
            'expires_at' => now()->addDays(7),
            'is_active' => true,
        ]);

        return $link;
    }
}

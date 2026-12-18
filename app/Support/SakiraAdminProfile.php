<?php

namespace App\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class SakiraAdminProfile
{
    /** @return array{name: string, detail: string} */
    public static function forUser(?Authenticatable $user): array
    {
        if (! $user) return ['name' => '', 'detail' => ''];

        $profile = ['name' => (string) ($user->name ?? ''), 'detail' => (string) ($user->email ?? '')];
        if (! (bool) ($user->is_admin ?? false) || ! Schema::hasTable('sakira_admin_accounts')) return $profile;

        $account = DB::table('sakira_admin_accounts')->where('user_id', $user->getAuthIdentifier())->value('account');
        if (is_string($account) && $account !== '') {
            return ['name' => $account, 'detail' => 'Akun admin'];
        }

        return $profile;
    }
}

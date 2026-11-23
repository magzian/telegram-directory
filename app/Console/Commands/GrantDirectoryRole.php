<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class GrantDirectoryRole extends Command
{
    protected $signature = 'directory:grant-role {email : User email address} {role : socials, seo, marketing, moderator, admin, or viewer}';

    protected $description = 'Assign a directory role to an existing user';

    public function handle(): int
    {
        $role = $this->argument('role');
        $allowedRoles = ['socials', 'seo', 'marketing', 'moderator', 'admin', 'viewer'];

        if (! in_array($role, $allowedRoles, true)) {
            $this->error('Role must be one of: '.implode(', ', $allowedRoles));

            return self::FAILURE;
        }

        $user = User::query()->where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('No user exists with that email address.');

            return self::FAILURE;
        }

        $user->update(['role' => $role]);
        $this->info("Assigned {$role} role to {$user->email}.");

        return self::SUCCESS;
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            [
                'nama'     => 'Administrator',
                'email'    => 'admin@gmail.com',
                'password' => config('seed_accounts.admin_password'),
                'role'     => 'admin',
            ],
            [
                'nama'     => 'Kasir Menu',
                'email'    => 'kasirmenu@gmail.com',
                'password' => config('seed_accounts.kasir_menu_password'),
                'role'     => 'kasir_menu',
            ],
            [
                'nama'     => 'Kasir Wahana',
                'email'    => 'kasirwahana@gmail.com',
                'password' => config('seed_accounts.kasir_wahana_password'),
                'role'     => 'kasir_wahana',
            ],
            [
                'nama'     => 'Kasir Oleh-Oleh',
                'email'    => 'kasiroleholeh@gmail.com',
                'password' => config('seed_accounts.kasir_oleholeh_password'),
                'role'     => 'kasir_oleholeh',
            ],
        ];

        $newAccounts = [];

        foreach ($accounts as $account) {
            if (Admin::where('email', $account['email'])->exists()) {
                continue;
            }

            if (
                !is_string($account['password']) ||
                trim($account['password']) === ''
            ) {
                throw new RuntimeException(
                    'Password seeder belum dikonfigurasi untuk role: '
                    . $account['role']
                );
            }

            $newAccounts[] = $account;
        }

        foreach ($newAccounts as $account) {
            Admin::firstOrCreate(
                ['email' => $account['email']],
                [
                    'nama'     => $account['nama'],
                    'password' => Hash::make($account['password']),
                    'role'     => $account['role'],
                ]
            );
        }
    }
}
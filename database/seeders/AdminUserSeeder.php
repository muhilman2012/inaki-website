<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@inaki.or.id';
        $admin = User::where('email', $email)->first();
        $legacy = 'InakiAdmin2026!';

        if ($admin && ! $admin->isAdmin()) {
            throw new RuntimeException('Email admin sudah digunakan oleh akun dengan peran lain.');
        }

        if ($admin && ! Hash::check($legacy, $admin->password)) {
            $this->command?->info('Akun administrator sudah tersedia.');

            return;
        }

        $password = config('inaki.initial_admin_password');
        if (! $password && $this->command?->getInput()->isInteractive()) {
            $password = $this->command->secret('Masukkan kata sandi admin (minimal 16 karakter)');
        }

        Validator::make(compact('password', 'legacy'), [
            'password' => ['required', 'string', 'min:16', 'different:legacy'],
        ])->validate();

        if (strlen($password) > 72) {
            throw new RuntimeException('Panjang kata sandi maksimum 72 byte.');
        }

        DB::transaction(function () use ($admin, $email, $password) {
            if ($admin) {
                $admin->forceFill(['password' => Hash::make($password), 'remember_token' => null])->save();

                if (config('session.driver') === 'database') {
                    DB::connection(config('session.connection'))->table(config('session.table'))->where('user_id', $admin->id)->delete();
                }

                return;
            }

            User::forceCreate([
                'name' => 'Administrator INAKI',
                'email' => $email,
                'email_verified_at' => now(),
                'password' => Hash::make($password),
                'role' => 'admin',
                'is_active' => true,
            ]);
        });
    }
}

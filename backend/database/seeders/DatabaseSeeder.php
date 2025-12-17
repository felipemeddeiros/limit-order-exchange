<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Alice',
                'email' => 'alice@test.com',
                'balance' => 10000,
                'assets' => [
                    ['symbol' => 'BTC', 'amount' => 5.25],
                    ['symbol' => 'ETH', 'amount' => 10.5],
                ],
            ],
            [
                'name' => 'Bob',
                'email' => 'bob@test.com',
                'balance' => 5000,
                'assets' => [
                    ['symbol' => 'BTC', 'amount' => 7.75],
                    ['symbol' => 'ETH', 'amount' => 4.2],
                ],
            ],
            [
                'name' => 'Charlie',
                'email' => 'charlie@test.com',
                'balance' => 2000,
                'assets' => [
                    ['symbol' => 'BTC', 'amount' => 8.15],
                    ['symbol' => 'ETH', 'amount' => 5.8],
                ],
            ],
        ];

        foreach ($users as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'balance' => $data['balance'],
            ]);

            foreach ($data['assets'] as $asset) {
                DB::table('assets')->insert([
                    'user_id' => $user->id,
                    'symbol' => $asset['symbol'],
                    'amount' => $asset['amount'],
                    'locked_amount' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}

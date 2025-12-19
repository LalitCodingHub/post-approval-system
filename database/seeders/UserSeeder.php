<?php

namespace Database\Seeders;


use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder {
    public function run() {
        User::create(
            [
                'name'=>'Author User',
                'email'=>'author@test.com',
                'password'=>Hash::make('password'),
                'role'=>'author'
            ]
        );
        User::create(
            [
                'name'=>'Manager User',
                'email'=>'manager@test.com',
                'password'=>Hash::make('password'),
                'role'=>'manager'
            ]
        );
        User::create(
            [
                'name'=>'Admin User',
                'email'=>'admin@test.com',
                'password'=>Hash::make('password'),
                'role'=>'admin'
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use App\Models\profile;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class profileseeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {profile::factory(190)->create();
//         DB::table("profiles")->insert([
// 'name'=>str::random(20),
// 'email'=>str::random(20).'@gmail.com',
// 'password'=>Hash::make('password'),
// 'bio'=>str::random(20),
//         ]);
    }
}

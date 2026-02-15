<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(){
    // {$this->call(profileseeder::class);
        // $this->call(PersonneSeeder::class);
        $this->call(CommandeSeeder::class);
        $this->call(PublicationSeeder::class);
        
        \App\Models\User::factory(10)->create();
        // \App\Models\User::factory(10)->create([
        //     "email"=> "test@exemple.com",
        //     "name"=>"test user",
        // ]);
    }
}

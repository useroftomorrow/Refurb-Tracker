<?php

namespace Database\Seeders;

use DB;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        //$this->call(StatusSeeder::class);
        DB::table('status')->insert([
            'id' => '1',
            'key' => 'available',
            'value' => 'beschikbaar',
            'active' => 'true',
        ]);

        //$this->call(LaptopsSeeder::class);
        DB::table('laptops')->insert([
            'id' => '1',
            'grades' => 'B',
            'status_id' => '1',
            'merk' => 'DELL',
            'model' => 'i5-1145G7',
            'serienummer' => 'vs3475',
            'ram' => 'SSD',
            'opslag' => '258GB',
            'processor' => 'AMD',
        ]);
        
        //$this->call(LenersSeeder::class);
        DB::table('leners')->insert([
            'id' => '1',
            'name' => 'Link',
            'email' => 'link.dries@gmail.com',
        ]);
        
        
        
        //$this->call(UitleningenSeeder::class);
        DB::table('uitleningen')->insert([
            'id' => '1',
            'laptops_id' => '1',
            'leners_id' => '1',
            'startdatum' => '03-03-2020',
            'vrw_retourdatum' => '02-04-2020',
            'wrkl_retourdatum' => '07-12-2020',
            'opmerking' => 'Te laat',
        ]);
    }
}

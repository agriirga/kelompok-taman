<?php

use Illuminate\Database\Seeder;

class DataRekrutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(UserTypeSeeder::class);
        $this->call(AdminRekrutSeeder::class);
        $this->call(mDocTypeSeeder::class);
    }
}

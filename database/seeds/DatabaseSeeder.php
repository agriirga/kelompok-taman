<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UserTypeSeeder::class);
        // $this->call(UserSeeder::class);
        // $this->call(mDocTypeSeeder::class);

        $this->call(UserTypeSeeder::class);
        $this->call(UserFreelanceSeeder::class);
        $this->call(AdminFreelanceSeeder::class);
        $this->call(mDocTypeSeeder::class);
        $this->call(MasterProjectSeeder::class);
        $this->call(MasterSkillSeeder::class);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        // আপনার তৈরি করা Seeder-কে এখানে যুক্ত করুন
        $this->call([
            EmployeeClientSeeder::class, // <-- এই লাইনটি যুক্ত করা হয়েছে
        ]);
        
        // যদি অন্য কোনো ডিফল্ট Seeder থাকে, তবে সেগুলো এর উপরে বা নিচে থাকবে।
        // User::factory(10)->create(); // উদাহরণস্বরূপ, Laravel-এর ডিফল্ট User factory
    }
}
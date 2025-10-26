<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\User;
use App\Models\Client;

class EmployeeClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ১. একটি Employee তৈরি করুন
        $employee1 = Employee::create(['name' => 'Arefin Shuvo']);

        // ২. ঐ Employee এর জন্য Users তৈরি করুন
        $userA = $employee1->users()->create(['name' => 'Rahman']);
        $userB = $employee1->users()->create(['name' => 'Sharmin']);
        
        // ৩. অন্য একজন Employee তৈরি করুন
        $employee2 = Employee::create(['name' => 'Fahim Khan']);
        $userC = $employee2->users()->create(['name' => 'Jannat']);


        // ৪. Client তৈরি করে Users এর সাথে যুক্ত করুন

        // Rahman এর Clients
        $userA->clients()->create(['name' => 'Rajib Telecom']);
        $userA->clients()->create(['name' => 'Shanta Garments']);
        
        // Sharmin এর Clients
        $userB->clients()->create(['name' => 'Ehsan Traders']);
        
        // Jannat এর Clients
        $userC->clients()->create(['name' => 'Digital Service Ltd.']);
        $userC->clients()->create(['name' => 'Future Corp.']);
    }
}
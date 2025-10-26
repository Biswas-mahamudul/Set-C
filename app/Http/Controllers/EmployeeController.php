<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Show a list of Employees and their associated Clients 
     * using the hasManyThrough relationship.
     */
    public function index()
    {
        // hasManyThrough সম্পর্ক ব্যবহার করে Employee এবং তার Clients ডেটা একসাথে ফেচ করা 
        // with('clients') ব্যবহার করে Eager Loading করা হয়েছে, যা Query কমিয়ে দেয়
        $employees = Employee::with('clients')->get(); 

        // ডেটা ভিউ-এ পাঠানো
        return view('employees.index', compact('employees'));
    }
}
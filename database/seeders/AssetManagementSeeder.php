<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class AssetManagementSeeder extends Seeder
{
    public function run(): void
    {
        // Employees
        $employees = [
            ['name' => 'John',    'email' => 'john@company.com',    'department' => 'Engineering'],
            ['name' => 'Sarah',   'email' => 'sarah@company.com',   'department' => 'Design'],
            ['name' => 'Alice',   'email' => 'alice@company.com',   'department' => 'Marketing'],
            ['name' => 'Bob',     'email' => 'bob@company.com',     'department' => 'Sales'],
            ['name' => 'Charlie', 'email' => 'charlie@company.com', 'department' => 'HR'],
        ];

        foreach ($employees as $emp) {
            Employee::create($emp);
        }

        $john  = Employee::where('name', 'John')->first();
        $sarah = Employee::where('name', 'Sarah')->first();

        // Assets
        $assets = [
            // Available (unassigned)
            ['name' => 'Dell Latitude 5540',    'type' => 'laptop',   'serial_number' => 'SN-LAP-001', 'status' => 'available',  'employee_id' => null],
            ['name' => 'MacBook Pro 14"',        'type' => 'laptop',   'serial_number' => 'SN-LAP-002', 'status' => 'available',  'employee_id' => null],
            ['name' => 'HP EliteDesk 800',       'type' => 'desktop',  'serial_number' => 'SN-DSK-001', 'status' => 'available',  'employee_id' => null],
            ['name' => 'LG 27UK850-W Monitor',   'type' => 'monitor',  'serial_number' => 'SN-MON-001', 'status' => 'available',  'employee_id' => null],
            ['name' => 'Samsung 32" Curved',     'type' => 'monitor',  'serial_number' => 'SN-MON-002', 'status' => 'available',  'employee_id' => null],
            ['name' => 'Logitech MX Keys',       'type' => 'keyboard', 'serial_number' => 'SN-KBD-001', 'status' => 'available',  'employee_id' => null],
            ['name' => 'Logitech MX Master 3',   'type' => 'mouse',    'serial_number' => 'SN-MSE-001', 'status' => 'available',  'employee_id' => null],

            // Assigned to John
            ['name' => 'ThinkPad X1 Carbon',    'type' => 'laptop',   'serial_number' => 'SN-LAP-003', 'status' => 'assigned',   'employee_id' => $john->id],

            // Assigned to Sarah
            ['name' => 'Apple Magic Mouse',      'type' => 'mouse',    'serial_number' => 'SN-MSE-002', 'status' => 'assigned',   'employee_id' => $sarah->id],
            ['name' => 'iPad Pro 12.9"',         'type' => 'tablet',   'serial_number' => 'SN-TAB-001', 'status' => 'assigned',   'employee_id' => $sarah->id],

            // Damaged
            ['name' => 'Dell Inspiron 15 3000',  'type' => 'laptop',   'serial_number' => 'SN-LAP-004', 'status' => 'damaged',    'employee_id' => null],
        ];

        foreach ($assets as $asset) {
            Asset::create($asset);
        }
    }
}

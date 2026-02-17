<?php
// Employee payroll data: 80 employees
$employees = [];

// Generate employee data
for ($i = 1; $i <= 80; $i++) {
    $firstName = ['John', 'Jane', 'Michael', 'Emily', 'David', 'Sarah', 'James', 'Jessica', 'Robert', 'Maria', 'William', 'Linda', 'Richard', 'Patricia', 'Joseph', 'Jennifer', 'Thomas', 'Lisa', 'Charles', 'Karen', 'Christopher', 'Nancy', 'Daniel', 'Betty', 'Matthew', 'Margaret', 'Anthony', 'Sandra', 'Mark', 'Ashley', 'Donald', 'Kimberly', 'Steven', 'Donna', 'Brian', 'Carol', 'Paul', 'Michelle', 'Andrew', 'Dorothy', 'Joshua', 'Melissa'];
    $lastName = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson', 'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin', 'Lee', 'Perez', 'Thompson', 'White', 'Harris', 'Sanchez', 'Clark', 'Ramirez', 'Lewis', 'Robinson', 'Young', 'Allen', 'King', 'Wright', 'Scott', 'Torres', 'Peterson', 'Phillips', 'Campbell', 'Parker'];
    
    $employees[] = [
        'id' => $i,
        'employee_id' => 'EMP' . str_pad($i, 4, '0', STR_PAD_LEFT),
        'first_name' => $firstName[array_rand($firstName)],
        'last_name' => $lastName[array_rand($lastName)],
        'position' => ['Manager', 'Supervisor', 'Developer', 'Designer', 'Analyst', 'Coordinator', 'Assistant', 'Specialist'][array_rand(['Manager', 'Supervisor', 'Developer', 'Designer', 'Analyst', 'Coordinator', 'Assistant', 'Specialist'])],
        'department' => ['IT', 'HR', 'Finance', 'Operations', 'Sales', 'Marketing'][array_rand(['IT', 'HR', 'Finance', 'Operations', 'Sales', 'Marketing'])],
        'hours_worked' => rand(35, 48),
        'hourly_rate' => round(rand(500, 3000) / 100, 2) * 100, // Between 500 and 3000
        'deductions' => round(rand(2000, 15000) / 100, 2) * 100 // Tax and benefits deductions
    ];
}

return $employees;
?>

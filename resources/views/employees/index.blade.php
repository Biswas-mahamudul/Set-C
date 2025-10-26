<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Clients (Has Many Through Relationship)</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .employee-card { border: 1px solid #ccc; margin-bottom: 20px; padding: 15px; border-radius: 8px; background-color: #f9f9f9; }
        .employee-card h3 { color: #007bff; margin-top: 0; }
        .client-list { list-style-type: square; margin-left: 20px; }
        .card-header { border-bottom: 1px solid #eee; padding-bottom: 5px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>List of Employees and Their Clients</h1>

    @foreach ($employees as $employee)
        <div class="employee-card">
            <div class="card-header">
                <h3>Employee: {{ $employee->name }}</h3>
            </div>
            
            @if ($employee->clients->count() > 0)
                <h4>Clients Handled (via Users):</h4>
                <ul class="client-list">
                    {{-- Accessing clients using the hasManyThrough relationship --}}
                    @foreach ($employee->clients as $client)
                        <li>{{ $client->name }}</li>
                    @endforeach
                </ul>
            @else
                <p>This employee currently has no clients.</p>
            @endif
        </div>
    @endforeach
</body>
</html>
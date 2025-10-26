<h1>Student Enrollment List</h1>

@if (session('success'))
    <div style="color: green; font-weight: bold;">
        {{ session('success') }}
    </div>
@endif

<table border="1" cellpadding="10" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Enrolled Subjects</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                <td>
                    @forelse ($student->subjects as $subject)
                        <span style="display: inline-block; background: #eee; padding: 3px 6px; margin: 2px; border-radius: 4px;">
                            {{ $subject->code }} ({{ $subject->name }})
                        </span>
                    @empty
                        <em>Not currently enrolled in any subjects.</em>
                    @endforelse
                </td>
                <td>
                    <a href="{{ route('students.enrollment.form', $student) }}" style="padding: 5px 10px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px;">
                        Manage Enrollment
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
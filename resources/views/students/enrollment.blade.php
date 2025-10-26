<h1>Manage Enrollment for: {{ $student->first_name }} {{ $student->last_name }}</h1>

<form method="POST" action="{{ route('students.enroll', $student) }}">
    @csrf

    <h2>Available Subjects</h2>

    @foreach ($allSubjects as $subject)
        <div>
            <label>
                <input 
                    type="checkbox" 
                    name="subject_ids[]" 
                    value="{{ $subject->id }}"
                    {{ in_array($subject->id, $enrolledSubjectIds) ? 'checked' : '' }}
                >
                {{ $subject->name }} ({{ $subject->code }})
            </label>
        </div>
    @endforeach
    
    <br>
    <button type="submit" style="padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
        Save Enrollment (Sync)
    </button>
    
    <a href="{{ route('students.index') }}" style="margin-left: 20px;">
        Cancel
    </a>
</form>

<hr>

@if ($student->subjects->isNotEmpty())
    <h3>Quick Drop Subject</h3>
    <form method="POST" action="">
        @csrf
        <select name="subject_to_drop">
            <option value="">-- Select Subject to Drop --</option>
            @foreach ($student->subjects as $subject)
                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
            @endforeach
        </select>
        
        </form>
@endif
<!DOCTYPE html>
<html>
<head>
    <title>Test Form</title>
</head>
<body>
    <h1>Simple Test Form</h1>

    <form method="POST" action="{{ route('instructor.test.form') }}">
        @csrf
        <div>
            <label>Test Field:</label>
            <input type="text" name="test_field" value="test value" required>
        </div>
        <button type="submit">Submit Test</button>
    </form>

    <hr>

    <h2>Time Off Form Test</h2>
    <form method="POST" action="{{ route('instructor.time-off.store') }}">
        @csrf
        <div>
            <label>Start Date:</label>
            <input type="date" name="start_date" value="{{ date('Y-m-d') }}" required>
        </div>
        <div>
            <label>End Date:</label>
            <input type="date" name="end_date" value="{{ date('Y-m-d') }}" required>
        </div>
        <div>
            <label>Type:</label>
            <select name="type" required>
                <option value="sick">Sick</option>
                <option value="personal">Personal</option>
                <option value="emergency">Emergency</option>
                <option value="vacation">Vacation</option>
            </select>
        </div>
        <div>
            <label>Reason:</label>
            <textarea name="reason" required>Test reason for time off</textarea>
        </div>
        <button type="submit">Submit Time Off</button>
    </form>

    <hr>
    <p>Form Action URLs:</p>
    <ul>
        <li>Test Form: {{ route('instructor.test.form') }}</li>
        <li>Time Off Store: {{ route('instructor.time-off.store') }}</li>
    </ul>
</body>
</html>

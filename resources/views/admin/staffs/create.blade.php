@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

@if (session('success'))
    <p>{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('admin.staff.store') }}">
    @csrf

    <input type="text" name="staff_id" placeholder="Staff ID" required><br>
    <input type="text" name="full_name" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Temporary Password" required><br>

    <select name="role" required>
        <option value="">Select Role</option>
        <option value="staff">Staff</option>
        <option value="area_leader">Area Leader</option>
        <option value="regional_coordinator">Regional Coordinator</option>
    </select><br>

    <select name="office_level" required>
        <option value="">Office Level</option>
        <option value="field">Field</option>
        <option value="area">Area</option>
        <option value="region">Region</option>
    </select><br>

    <button type="submit">Register Staff</button>
</form>

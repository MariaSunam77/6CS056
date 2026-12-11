
<x-layouts.app title="Edit Student">

    <h1>Edit Student</h1>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $student->name) }}"
                required
            >
            @error('name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $student->email) }}"
                required
            >
            @error('email')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                value="{{ old('phone', $student->phone) }}"
                placeholder="e.g. 9841234567"
                pattern="\+?[0-9]{10,15}"
                title="Enter 10 to 15 digits, optionally starting with +"
                maxlength="16"
                required
            >
            @error('phone')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <textarea
                id="address"
                name="address"
            >{{ old('address', $student->address) }}</textarea>
            @error('address')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="date_of_birth">Date of Birth</label>
            <input
                type="date"
                id="date_of_birth"
                name="date_of_birth"
                value="{{ old('date_of_birth', $student->date_of_birth ? \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('Y-m-d') : '') }}"
                max="{{ now()->subYears(16)->toDateString() }}"
                required
            >
            <small>Student must be at least 16 years old.</small>
            @error('date_of_birth')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn">Update Student</button>

        <a href="{{ route('students.index') }}"  class="btn btn-secondary">Cancel</a>
    </form>

    <style>
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 18px;
        }

        .form-group label {
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            max-width: 500px;
            box-sizing: border-box;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        .form-group textarea {
            min-height: 90px;
        }

        .error-message {
            color: #c62828;
            font-size: 13px;
            margin: 0;
        }
    </style>

</x-layouts.app>

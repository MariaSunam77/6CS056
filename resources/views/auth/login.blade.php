
<x-layouts.app title="Login">

    <div class="auth-container">
        <div class="auth-card">

            <h1>Welcome Back</h1>
            <p class="auth-subtitle">Login to access your account.</p>

            @if(session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error-message">
                    Please check your email and password.
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        autocomplete="email"
                        required
                    >
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="auth-button">
                    Login
                </button>
            </form>

            <p class="auth-footer">
                Don't have an account?
                <a href="{{ route('register') }}">Register here</a>
            </p>

        </div>
    </div>

    <style>
        .auth-container {
            max-width: 440px;
            margin: 45px auto;
            padding: 20px;
        }

        .auth-card {
            background: white;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
        }

        .auth-card h1 {
            margin: 0 0 8px;
            text-align: center;
        }

        .auth-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 28px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 20px;
        }

        .form-group label {
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #c72323;
        }

        .auth-button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #f1621b;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .auth-button:hover {
            background: #ffa86a;
        }

        .auth-footer {
            text-align: center;
            margin-top: 22px;
        }

        .auth-footer a {
            font-weight: 600;
        }

        .field-error, .error-message {
            color: #c62828;
            font-size: 13px;
        }

        .success-message {
            color: #237a3b;
            margin-bottom: 15px;
        }
    </style>

</x-layouts.app>

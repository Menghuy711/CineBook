<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook - Register</title>
</head>

<body>

    
    <h1>Welcome to CineBook</h1>
    <p>Create your customer account</p>

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <!-- Full Name -->
        <div>
            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter your full name" 
                value="{{ old('name') }}"
                
                required>

            @error('name')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <!-- Email -->
        <div>
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                value="{{ old('email') }}"
                required>

            @error('email')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <!-- Password -->
        <div>
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Create a password"
                required>

            @error('password')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation">Confirm Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Confirm your password"
                required>
        </div>
        <br>
        <button type="submit">Create Account</button>
    </form>

    <p>Already have an account? <a href="{{ route('login') }}" style="text-decoration: none;">Login</a></p>


</body>

</html>
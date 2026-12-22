<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook - Login</title>
</head>

<body>

    <h1>Welcome to CineBook</h1>
    <p>Login to your account</p>

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf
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
                <p style="color: red;">{{ $message }}</p>
            @enderror

        </div>
        <br>
        <div>
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required>

            @error('password')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <button type="submit">Login</button>
    </form>

</body>

</html>
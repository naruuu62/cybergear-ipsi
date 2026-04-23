<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body style="font-family: Arial; padding: 50px;">

    <h2>Login CyberGear</h2>

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label>Email</label><br>
            <input type="email" name="email" required>
        </div>

        <div style="margin-top:10px;">
            <label>Password</label><br>
            <input type="password" name="password" required>
        </div>

        <button type="submit" style="margin-top:15px;">
            Login
        </button>
    </form>

</body>
</html>
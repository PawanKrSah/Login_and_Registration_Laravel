<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body { font-family: sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; background: #f0f2f5; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        .error { color: red; font-size: 14px; }
        .link { display: block; text-align: center; margin-top: 10px; font-size: 14px; }
    </style>
</head>
<body>

<div class="card">
    <h2 style="text-align: center;">Register</h2>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/register">
        @csrf
        
        <label>Name</label>
        <input type="text" name="name" required placeholder="Full Name" value="{{ old('name') }}">

        <label>Email</label>
        <input type="email" name="email" required placeholder="Email Address" value="{{ old('email') }}">

        <label>Password</label>
        <input type="password" name="password" required placeholder="Password (min 6 chars)">

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required placeholder="Retype Password">

        <button type="submit">Register</button>
    </form>

    <a href="/login" class="link">Already have an account? Login</a>
</div>

</body>
</html>
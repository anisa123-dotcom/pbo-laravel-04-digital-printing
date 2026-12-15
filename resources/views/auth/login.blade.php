<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Percetakan</title>
</head>
<body>
    <h2>Login</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 12px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email">Email</label><br>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div style="margin-top: 10px;">
            <label for="password">Password</label><br>
            <input id="password" type="password" name="password" required>
        </div>

        <div style="margin-top: 10px;">
            <label>
                <input type="checkbox" name="remember"> Ingat saya
            </label>
        </div>

        <div style="margin-top: 14px;">
            <button type="submit">Masuk</button>
        </div>
    </form>
</body>
</html>
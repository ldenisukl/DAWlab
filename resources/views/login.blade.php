<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <p>Pagina de autentificare (demo – nu se conectează efectiv).</p>

    <!-- Formular -->
    <form action="/login" method="POST">
        @csrf
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" required>
        <br>
        <label for="password">Parolă:</label>
        <input type="password" name="password" id="password" required>
        <br><br>
        <button type="submit">Autentificare</button>
    </form>

    <br>
    <a href="{{ url('/') }}">Home</a>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Pagina Principală</title>
</head>
<body>
    <h1>Bine ai venit pe pagina principală!</h1>
    <p>Aceasta este pagina principală a aplicației tale Laravel.</p>

    <nav>
        <ul>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/about') }}">About</a></li>
            <li><a href="{{ route('contact.page') }}">Contact</a></li>
            <li><a href="{{ url('/login') }}">Login</a></li>
        </ul>
    </nav>

    <hr>

    <p>Exemple de rute cu parametri:</p>
    <ul>
        <li><a href="{{ url('/user/123') }}">Profil utilizator ID=123</a></li>
        <li><a href="{{ url('/article/tech/5') }}">Articol categoria Tech ID=5</a></li>
    </ul>

    <hr>

    <p>Zona admin (demo, fără autentificare reală):</p>
    <ul>
        <li><a href="{{ url('/admin') }}">Admin</a></li>
        <li><a href="{{ url('/admin/users') }}">Admin Users</a></li>
        <li><a href="{{ url('/admin/settings') }}">Admin Settings</a></li>
    </ul>
</body>
</html>

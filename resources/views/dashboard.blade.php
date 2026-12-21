<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

    <h1>Selamat datang!</h1>

    <p>
        Kamu berhasil login ke Laravel.
    </p>

    <p>
        Nama: {{ auth()->user()->name }}
    </p>

    

    <form action="/logout" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>

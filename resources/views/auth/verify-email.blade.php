
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email</title>
</head>
<body>

    <h2>Verifikasi Email Kamu</h2>

    <p>
        Kami telah mengirimkan link verifikasi
        ke alamat email kamu.
    </p>

    <p>
        Silakan buka email dan klik link
        verifikasi untuk mengaktifkan akun.
    </p>

    @if (session('message'))
        <p>{{ session('message') }}</p>
    @endif

    <form method="POST"
          action="{{ route('verification.send') }}">
        @csrf

        <button type="submit">
            Kirim Ulang Email Verifikasi
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>

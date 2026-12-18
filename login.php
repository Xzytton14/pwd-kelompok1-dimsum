<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <header>
        <h1>Selamat Datang di Dimsum Party</h1>
    </header>

    <main>
        <p>Silahkan masukkan akun anda</p>
        <form action="proses_login.php" method="post">
            <label for="username">Username:</label><br>
            <input type="text" id="username" name="username" required><br><br>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required><br>
            <a href="register.php">Belum punya akun?</a><br><br>
            <button type="submit">Login</button>
        </form>
    </main>
</body>
</html>
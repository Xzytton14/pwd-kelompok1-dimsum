<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <header>
        <h2>Buat Akunmu</h2>
    </header>

    <main>
        <p>Isi form dibawah</p>
        <form action="proses_register.php" method="post">
            <label for="nama">Nama Lengkap:</label><br>
            <input type="text" id="nama" name="nama" required><br><br>
            <label for="username">Username:</label><br>
            <input type="text" id="username" name="username" required><br><br>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required><br>
            <p>Sudah punya akun? <a href="login.php">Masuk disini</a></p><br><br>
            <button type="submit">Register</button>
        </form>
    </main>
</body>
</html>
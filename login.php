<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 500px;
            font-family: sans-serif;
        }

        h2 {
            display: flex;
            justify-content: center;
        }

        main {
            display: flex;
            justify-content: start;
            border: 1px black solid;
            border-radius: 19px;
            padding: 30px;
            box-shadow: 6px 10px rgba(83, 83, 83, 0.411);
        }

        .kartu-form {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .kartu-input {
            font-weight: bold;
        }

        .kartu-input input {
            width: 350px;
            height: 25px;
            border: 1px black solid;
            border-radius: 5px;
        }

        .submit {
            display: flex;
            justify-content: center;
        }

        .submit button {
            color: whitesmoke;
            background-color: #b10a0aec;
            border: 2px rgb(160, 157, 157) solid;
            width: 350px;
            height: 35px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: bold;
        }

        .submit :hover {
            background-color: #920606f1;
        }

        p, a {
            font-size: 15px;
        }

        .warning {
            background: #fdecea; 
            border-left: 4px solid #c0392b; 
            height: 20px;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="kartu-utama">
        <header>
            <h2>Selamat Datang di Dimsum Party</h2>
        </header>

        <main>
            <div class="kartu-form">
                <form action="proses_login.php" method="post">
                    <div class="kartu-input">
                        <label for="user">Username:</label><br>
                        <input type="text" id="user" name="username" required><br><br>
                    </div>
                    <div class="kartu-input">
                        <label for="password">Password:</label><br>
                        <input type="password" id="password" name="password" required><br>
                    </div>
                    <p>Belum punya akun? <a href="register.php">Buat akun disini</a></p>
                    <?php if (isset($_SESSION['error'])): ?>
                    <div class="warning">
                        <?= htmlspecialchars($_SESSION['error']); ?>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                    <?php endif; ?>
                    <div class="submit">
                        <button type="submit" name="login">Login</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
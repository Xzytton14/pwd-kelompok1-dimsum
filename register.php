<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 500px;
            font-family: sans-serif;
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
            border: 2px rgb(136, 4, 4) solid;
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
            margin-bottom: 5px;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="kartu-utama">
        <header>
            <h2>Buat Akunmu Disini</h2>
        </header>
        <main>
            <div class="kartu-form">
                <form action="proses_register.php" method="post">
                    <div class="kartu-input">
                        <label for="nama">Nama Lengkap:</label><br>
                        <input type="text" id="nama" name="nama"><br><br>
                    </div>
                    <div class="kartu-input">
                        <label for="username">Username:</label><br>
                        <input type="text" id="username" name="username"><br><br>
                    </div>
                    <div class="kartu-input">
                        <label for="password">Password:</label><br>
                        <input type="password" id="password" name="password"><br>
                    </div>
                    <p>Sudah punya akun? <a href="login.php">Masuk disini</a></p><br>
                    <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
                    <div class="warning">
                        <?php foreach ($_SESSION['errors'] as $error): ?>
                            <div><?= htmlspecialchars($error); ?></div>
                        <?php endforeach; ?>
                    </div>
                    <?php unset($_SESSION['errors']); ?>
                    <?php endif; ?>
                    <div class="submit">
                        <button type="submit">Register</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
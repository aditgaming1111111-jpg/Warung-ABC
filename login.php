<?php 

    session_start();

    if ( isset($_SESSION['pesan_error'])) {
        echo '<p>' . $_SESSION['pesan_error'] . '</p>';
        unset($_SESSION['pesan_error']);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Warung ABC</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <style>

        body {
            font-family: 'poppins';
            margin: 0;
            padding: 0;
            border: none;
            text-align: center;
        }

        form {
            border: 1px solid #000;
            margin: auto;
            margin-top: 50px;
            height: 200px;
            width: 400px;
            text-align: center;
            border-radius: 20px;
        }

        button {
            background-color: #fff;
            color: #000;
            border: 1px solid #000;
            border-radius: 5px;
            padding: 1px 17px;
            transition: 0.3s ease;
        }

        button:hover {
            background-color: #000;
            color: #fff;
            transform: scale(1.1);
        }

    </style>

</head>
<body>

    <form action="../proses/proses_login.php" method="POST">

        <h2>Login Warung </h2>

        <table>
            <tr>
                <p>Username: <input type="text" name="username" required></p>
            </tr>
            <tr>
                <p>Password: <input type="password" name="password"></p>
            </tr>
            <tr>
                <button type="submit" name="login">Login</button>
            </tr>
        </table>

    </form>
    
</body>
</html>
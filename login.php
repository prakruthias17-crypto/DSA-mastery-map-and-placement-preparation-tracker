<?php
session_start();

$error = "";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "Prakruthi" && $password == "1234"){
        $_SESSION['user'] = $username;
        header("Location: index.php");
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - DSA Tracker</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #141e30, #243b55);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        .background-circles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .background-circles span {
            position: absolute;
            display: block;
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            animation: move 20s linear infinite;
            bottom: -150px;
        }

        .background-circles span:nth-child(1) {
            left: 10%;
            width: 100px;
            height: 100px;
            animation-duration: 18s;
        }

        .background-circles span:nth-child(2) {
            left: 25%;
            animation-duration: 22s;
        }

        .background-circles span:nth-child(3) {
            left: 45%;
            width: 120px;
            height: 120px;
            animation-duration: 25s;
        }

        .background-circles span:nth-child(4) {
            left: 65%;
            animation-duration: 17s;
        }

        .background-circles span:nth-child(5) {
            left: 85%;
            width: 90px;
            height: 90px;
            animation-duration: 20s;
        }

        @keyframes move {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.5;
            }
            100% {
                transform: translateY(-1200px) rotate(720deg);
                opacity: 0;
            }
        }

        .login-box {
            position: relative;
            width: 380px;
            padding: 40px;
            border-radius: 20px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            text-align: center;
            color: white;
            z-index: 1;
        }

        .login-box h1 {
            margin-bottom: 10px;
            font-size: 32px;
        }

        .login-box p {
            margin-bottom: 25px;
            color: #dcdcdc;
        }

        .login-box input {
            width: 100%;
            padding: 14px;
            margin: 12px 0;
            border: none;
            outline: none;
            border-radius: 10px;
            background: rgba(255,255,255,0.15);
            color: white;
            font-size: 15px;
        }

        .login-box input::placeholder {
            color: #e0e0e0;
        }

        .login-box button {
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(90deg, #00c6ff, #0072ff);
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-box button:hover {
            transform: scale(1.03);
            box-shadow: 0 0 15px rgba(0,198,255,0.5);
        }

        .error {
            background: rgba(255, 0, 0, 0.2);
            color: #ffb3b3;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .demo-details {
            margin-top: 20px;
            font-size: 14px;
            color: #dcdcdc;
            background: rgba(255,255,255,0.08);
            padding: 10px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <div class="background-circles">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <div class="login-box">
        <h1>🔐 Login</h1>
        <p>Welcome to DSA Mastery & Placement Tracker</p>

        <?php if($error != "") { ?>
            <div class="error">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="post">
            <input type="text" name="username" placeholder="Enter Username" required>
            <input type="password" name="password" placeholder="Enter Password" required>

            <button type="submit" name="login">Login</button>
        </form>

    </div>

</body>
</html>
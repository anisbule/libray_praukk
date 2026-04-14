<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
   <link rel="stylesheet" href="../assets/login.css">
</head>
<body>

<div class="login-box">
    <h2>📚 The Library</h2>

    <form method="POST" action="proses_login.php">
        
        <div class="input-box">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="input-box">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button class="btn">Login</button>
    </form>
    <p style="margin-top: 20px;">
    Belum punya akun? <a href="register.php" style="color: white; font-weight: bold;">Daftar di sini</a>
</p>
</div>

</body>
</html>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Parkir</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
    * {
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: linear-gradient(135deg, #003092, #005bea, #4facfe);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* CARD LOGIN */

    .login-container {
        background: rgba(255, 255, 255, 0.95);
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        width: 100%;
        max-width: 600px;
        min-height: 300px;
        transition: 0.3s;
    }

    .login-container:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.18);
    }

    /* HEADER */

    .login-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .login-header h1 {
        color: #003092;
        font-weight: 600;
        font-size: 30px;
    }

    .login-header p {
        color: #777;
        font-size: 14px;
    }

    /* INPUT */

    .form-control {
        margin-bottom: 15px;
        padding: 12px 15px;
        border-radius: 50px;
        border: 1px solid #ddd;
        transition: 0.25s;
    }

    .form-control:focus {
        border-color: #ff7a00;
        box-shadow: 0 0 0 0.15rem rgba(255, 122, 0, 0.25);
    }

    /* BUTTON */

    .btn-login {
        width: 200px;
        display: block;
        margin: 20px auto;
        padding: 12px;
        background: linear-gradient(135deg, #ff7a00, #ffb347);
        border: none;
        border-radius: 50px;
        color: white;
        font-weight: 500;
        transition: 0.3s;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        opacity: 0.9;
    }

    /* ERROR */

    .error-message {
        background: #ffe8d6;
        color: #cc5500;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
        text-align: center;
        font-size: 14px;
    }
</style>
</head>

<body>

    <div class="login-container">

        <div class="login-header">
            <h1>WELCOME !</h1>
            <p>Log in to manage the parking system.</p>
        </div>

        <?php
        require_once 'helpers/session.php';

        if (is_logged_in()) {
            header('Location: index.php');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                $error = 'Username dan password harus diisi!';
            } else {

                if (login($username, $password)) {
                    header('Location: index.php');
                    exit();
                } else {
                    $error = 'Username atau password salah!';
                }
            }
        }
        ?>

        <?php if (isset($error)): ?>
            <div class="error-message"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <button type="submit" class="btn-login">Login</button>

        </form>


    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
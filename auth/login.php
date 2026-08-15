<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/png" href="/saims/assets/img/tesda-logo.png?v=2">
    <link
        rel="icon"
        type="image/png"
        href="/saims/assets/img/tesda-logo.png?v=4">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TESDA SAIMS Login</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #eef4ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-card {
            width: 420px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        }

        .logo {
            width: 90px;
        }

        .title {
            color: #0d6efd;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="card login-card">

        <div class="card-body p-5">

            <div class="text-center">

                <!-- Temporarily remove if logo doesn't appear -->
                <!-- <img src="../assets/img/tesda-logo.png" class="logo mb-3"> -->

                <h2 class="title">𝐖𝐄𝐋𝐂𝐎𝐌𝐄 𝐓𝐎 𝐓𝐄𝐒𝐃𝐀</h2>

                <p class="text-muted">
                    Scholarship Allocation and Implementation Monitoring System
                </p>

            </div>

            <form action="login_process.php" method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Username
                    </label>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        required>

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required>

                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>

            </form>

        </div>

    </div>

</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annaiveilankannis College Login</title>

    <link rel="icon" type="image/png"
        href="<?php echo base_url('assets/Images/Background/Login/favicon.png'); ?>" sizes="64x64">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            background: url("<?php echo base_url('assets/Images/Background/Login/AVCAS_Login.png'); ?>") center/cover no-repeat;
        }

        /* Dark overlay */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: linear-gradient(120deg,
                    rgba(0, 0, 0, 0.65),
                    rgba(0, 0, 0, 0.35));
            z-index: -1;
        }

        .erp-wrapper {
            width: 100%;
            display: flex;
        }

        /* LEFT BRAND PANEL */
        .erp-brand {
            width: 55%;
            padding: 80px;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .erp-brand h1 {
            font-size: 38px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .erp-brand h2 {
            font-size: 20px;
            font-weight: 400;
            opacity: 0.9;
            margin-bottom: 20px;
        }

        .erp-brand p {
            font-size: 15px;
            line-height: 1.7;
            max-width: 520px;
            opacity: 0.9;
        }

        /* RIGHT LOGIN PANEL */
        .erp-login {
            width: 45%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 420px;
            padding: 36px 30px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 1);
            backdrop-filter: blur(12px);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .login-card img {
            width: 240px;
            margin-bottom: 20px;
        }

        .login-title {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 25px;
            color: #333;
        }

        .input-group {
            text-align: left;
            margin-bottom: 16px;
        }

        .input-group label {
            font-size: 13px;
            color: #444;
            margin-bottom: 6px;
            display: block;
        }

        .input-group input {
            width: 100%;
            padding: 13px 14px;
            border-radius: 10px;
            border: 1px solid #d0d7de;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            outline: none;
            border-color: #005ccc;
            box-shadow: 0 0 0 3px rgba(0, 92, 204, 0.15);
        }

        .remember-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 18px;
            color: #555;
        }

        .btn {
            width: 100%;
            padding: 13px;
            font-size: 16px;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #005ccc, #003d99);
            color: #fff;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 25px rgba(0, 92, 204, 0.35);
        }

        #errorBox {
            display: none;
            background: #ffebeb;
            border: 1px solid #ffb3b3;
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            color: #b10000;
            margin-bottom: 15px;
        }

        /* MOBILE */
        @media (max-width: 900px) {
            .erp-brand {
                display: none;
            }

            .erp-login {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="erp-wrapper">

        <!-- LEFT -->
        <div class="erp-brand">
            <h1>Annai Veilankanni's Group Of Educational Institution</h1>
            <h2>Enterprise Resource Planning System</h2>
            <p>
                A centralized digital platform for students, faculty, and administrators to
                manage academics, administration, and institutional operations efficiently.
            </p>
        </div>

        <!-- RIGHT -->
        <div class="erp-login">
            <div class="login-card">

                <img src="<?php echo base_url('assets/Images/Background/Login/Login-Logo2.png'); ?>" alt="College Logo">

                <div class="login-title">Sign in to ERP Portal</div>

                <?php if ($this->session->flashdata('error_message')): ?>
                    <div id="errorBox">
                        <?= $this->session->flashdata('error_message') ?>
                    </div>
                <?php endif; ?>

              <form method="POST" action="<?php echo base_url('Authentication/Verify'); ?>">

    <div class="input-group">
        <label>Username</label>
        <input type="text" name="UserName" required>
    </div>

    <div class="input-group">
        <label>Password</label>

        <div style="position:relative;">
            <input type="password" 
                   name="Password" 
                   id="Password"
                   placeholder="YYYY-MM-DD"
                   required>

            <!-- ✅ Eye Icon -->
            <span id="togglePassword"
                  style="
                    position:absolute;
                    right:10px;
                    top:50%;
                    transform:translateY(-50%);
                    cursor:pointer;
                    font-size:18px;
                    color:#555;">
                👁
            </span>
        </div>
    </div>

    <div class="remember-row">
        <label>
            <input type="checkbox" name="remember"> Remember me
        </label>
        <span style="color:#005ccc; cursor:pointer;">Forgot password?</span>
    </div>

    <button type="submit" class="btn">Login</button>

</form>

            </div>
        </div>

    </div>

    <script>
        window.onload = function () {
            var box = document.getElementById('errorBox');
            if (box) {
                box.style.display = "block";
                box.style.opacity = 0;
                box.style.transition = "opacity 0.5s ease";
                setTimeout(() => box.style.opacity = 1, 50);

                setTimeout(function () {
                    box.style.opacity = 0;
                    setTimeout(() => box.remove(), 500);
                }, 5000);
            }
        };
    </script>
<script>
    document.getElementById("togglePassword").addEventListener("click", function () {

        let passwordField = document.getElementById("Password");

        if (passwordField.type === "password") {
            passwordField.type = "text";
            this.innerHTML = "🙈";   // Hide icon
        } else {
            passwordField.type = "password";
            this.innerHTML = "👁";   // Show icon
        }
    });
</script>
</body>

</html>

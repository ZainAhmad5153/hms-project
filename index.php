<?php

require('inc/dbPlayer.php');
require('inc/sessionManager.php');
$msg="";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["btnLogin"])) {

        $db = new \dbPlayer\dbPlayer();
        $msg = $db->open();

        if ($msg == "true") {
            $rawPassword = isset($_POST['password']) ? $_POST['password'] : '';
            $userPass = md5("hms2015" . $rawPassword);
            $legacyPass = md5($rawPassword);
            $loginId = $db->escape($_POST["email"]);
            $query = "select loginId,userGroupId,password,name,userId from users where loginId='" . $loginId . "' and (password='" . $userPass . "' OR password='" . $legacyPass . "');";
            $result = $db->getData($query);

            if ($result && !is_string($result) && !is_bool($result) && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $ses = new \sessionManager\sessionManager();
                $ses->start();
                $ses->Set("loginId", $row['loginId']);
                $ses->Set("userGroupId", $row['userGroupId']);
                $ses->Set("name", $row['name']);
                $ses->Set("userIdLoged", $row['userId']);

                if ($row['userGroupId'] == "UG004") {
                    header('Location: sdashboard.php');
                    exit();
                } elseif ($row['userGroupId'] == "UG003") {
                    header('Location: edashboard.php');
                    exit();
                } else {
                    header('Location: dashboard.php');
                    exit();
                }
            } else {
                $msg = "Login Id or Password Wrong!";
            }
        }

    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <title>HMS</title>

    <!-- Bootstrap Core CSS -->
    <link href="./dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="./dist/css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="./dist/css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="./dist/css/sb-admin-2.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="./dist/css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="./dist/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <style>
        :root {
            --login-primary: #1f4eb3;
            --login-primary-dark: #163c8d;
            --login-soft: #eef4ff;
            --login-border: #d8e3f5;
            --login-text: #0f172a;
            --login-muted: #64748b;
            --login-danger: #d7263d;
        }

        body {
            font-family: "Inter", "Segoe UI", Tahoma, Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(20, 48, 111, 0.7), rgba(5, 150, 105, 0.45)),
                        url("./dist/images/bg.jpg") center center / cover no-repeat fixed;
            color: var(--login-text);
        }

        .login-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.55);
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.25);
            backdrop-filter: blur(5px);
            overflow: hidden;
        }

        .login-header {
            padding: 24px 26px 12px;
            border-bottom: 1px solid #edf2fa;
        }

        .login-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .login-brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }

        .login-title {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #0f2f70;
            letter-spacing: 0.2px;
        }

        .login-subtitle {
            margin: 3px 0 0;
            color: var(--login-muted);
            font-size: 13px;
            font-weight: 500;
        }

        .login-body {
            padding: 22px 26px 24px;
        }

        .login-label {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
            text-transform: uppercase;
            letter-spacing: 0.55px;
        }

        .input-group {
            margin-bottom: 14px;
        }

        .input-group-addon {
            background: var(--login-soft);
            border: 1px solid var(--login-border);
            color: #3b4f7c;
            border-radius: 10px 0 0 10px;
        }

        .login-input {
            border: 1px solid var(--login-border);
            border-left: 0;
            height: 44px;
            border-radius: 0 10px 10px 0;
            box-shadow: none;
        }

        .login-input:focus {
            border-color: #86aef4;
            box-shadow: 0 0 0 3px rgba(79, 124, 218, 0.18);
        }

        .login-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 4px 0 12px;
            font-size: 13px;
        }

        .login-meta a {
            color: var(--login-primary);
            font-weight: 600;
            text-decoration: none;
        }

        .login-meta a:hover {
            color: var(--login-primary-dark);
            text-decoration: underline;
        }

        .login-error {
            display: block;
            margin-bottom: 12px;
            color: var(--login-danger);
            font-size: 13px;
            font-weight: 600;
            min-height: 18px;
        }

        .btn-login {
            width: 100%;
            height: 46px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--login-primary), #3b82f6);
            border: 0;
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.3px;
            transition: all 0.18s ease-in-out;
        }

        .btn-login:hover,
        .btn-login:focus {
            color: #fff;
            background: linear-gradient(135deg, var(--login-primary-dark), #2563eb);
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(31, 78, 179, 0.25);
        }

        .login-footer {
            margin-top: 16px;
            text-align: center;
            color: var(--login-muted);
            font-size: 12px;
        }
    </style>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>
<div class="login-shell">
    <div class="login-card">
        <div class="login-header">
            <a class="login-brand" href="index.php">
                <img src="./dist/images/logo.png" alt="HMS Logo">
                <div>
                    <h1 class="login-title">Hostel Management</h1>
                    <p class="login-subtitle">Secure campus operations portal</p>
                </div>
            </a>
        </div>
        <div class="login-body">
            <form name="login" action="index.php" method="post" enctype="multipart/form-data">
                <label class="login-label">Login ID</label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                    <input class="form-control login-input" placeholder="Enter login id" name="email" type="text" autofocus required>
                </div>

                <label class="login-label">Password</label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                    <input class="form-control login-input" placeholder="Enter password" name="password" type="password" required>
                </div>

                <div class="login-meta">
                    <label style="margin:0;font-weight:500;color:#475569;">
                        <input name="remember" type="checkbox" value="Remember Me"> Remember Me
                    </label>
                    <a href="#" onclick="return false;">Forgot Password?</a>
                </div>

                <span id="loginMsg" class="login-error"><?php echo htmlspecialchars($msg); ?></span>

                <button type="submit" name="btnLogin" class="btn btn-login">
                    <i class="fa fa-sign-in"></i> Login to Dashboard
                </button>

                <div class="login-footer">
                    Hostel Management System &copy; <?php echo date("Y"); ?>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- jQuery -->
<script src="./dist/js/jquery.min.js"></script>

<!-- Bootstrap Core JavaScript -->
<script src="./dist/js/bootstrap.min.js"></script>

<!-- Metis Menu Plugin JavaScript -->
<script src="./dist/js/metisMenu.min.js"></script>

<!-- Morris Charts JavaScript
<script src="./dist/js/raphael-min.js"></script>
<script src="./dist/js/morris.min.js"></script>
<script src="./dist/js/morris-data.js"></script>
 -->
<!-- Custom Theme JavaScript -->
<script src="./dist/js/sb-admin-2.js"></script>

</body>

</html>

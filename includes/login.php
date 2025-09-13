<?php
include 'db.php';
include '../layouts/header.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            font-weight: 300;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.8), rgba(20, 20, 40, 0.9)),
                url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            color: #ffffff;
        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-title {
            font-size: 28px;
            font-weight: 200;
            color: #ffffff;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .login-subtitle {
            font-size: 14px;
            font-weight: 300;
            color: rgba(255, 255, 255, 0.7);
            letter-spacing: 0.5px;
        }

        .nav-tabs {
            display: flex;
            margin-bottom: 30px;
            border-radius: 12px;
            background: rgba(0, 0, 0, 0.2);
            padding: 4px;
        }

        .nav-tab {
            flex: 1;
            text-align: center;
            padding: 12px 20px;
            cursor: pointer;
            border-radius: 10px;
            font-weight: 300;
            font-size: 14px;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
        }

        .nav-tab.active {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            font-weight: 400;
        }

        .nav-tab:hover {
            color: #ffffff;
            text-decoration: none;
        }

        .form-container {
            display: none;
        }

        .form-container.active {
            display: block;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 300;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.8);
            letter-spacing: 0.3px;
        }

        .form-control {
            width: 100%;
            padding: 15px 18px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            font-weight: 300;
            font-size: 15px;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
            font-weight: 300;
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='rgba(255,255,255,0.7)' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 35px;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-weight: 400;
            font-size: 15px;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            outline: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            flex: 1;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            text-decoration: none;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 300;
            font-size: 14px;
            letter-spacing: 0.3px;
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.15);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #ff6b7a;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.15);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #6bcf7f;
        }

        @media (max-width: 768px) {
            .login-card {
                margin: 20px;
                padding: 30px 25px;
            }

            .login-title {
                font-size: 24px;
            }

            .btn-group {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1 class="login-title">Welcome Back</h1>
                <p class="login-subtitle">Please sign in to continue</p>
            </div>

            <!-- Flash Messages -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?php echo $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <!-- Navigation Tabs -->
            <div class="nav-tabs">
                <a href="#" class="nav-tab tourist-tab active">Tourist</a>
                <a href="#" class="nav-tab agency-tab">Agency</a>
            </div>

            <!-- Tourist Login Form -->
            <?php
            //Log In Query..Tourist
            if (isset($_POST['tourist_login'])) {
                $email      = htmlentities($_POST['tourist_email']);
                $password   = htmlentities($_POST['tourist_password']);

                if (empty($email) || empty($password)) {
                    $_SESSION['error'] = 'Please Fill All Fields';
                    header('Location: login.php');
                    return;
                }

                $stmt = $pdo->prepare('SELECT * FROM tourists WHERE tourist_email = :tourist_email');
                $stmt->execute([':tourist_email'    => $email]);
                $tourist = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($email !== $tourist['tourist_email']) {
                    $_SESSION['error'] = 'Info is Wrong';
                    header('Location: login.php');
                    return;
                } elseif ($email == $tourist['tourist_email']) {
                    if (password_verify($password, $tourist['tourist_password'])) {
                        $_SESSION['tourist_id']         = $tourist['tourist_id'];
                        $_SESSION['tourist_username']   = $tourist['tourist_username'];
                        $_SESSION['tourist_email']      = $tourist['tourist_email'];
                        $_SESSION['tourist_status']     = $tourist['tourist_status'];

                        if ($_SESSION['tourist_status'] == 'unapproved') {
                            $_SESSION['error'] = 'You need Admin\'s Approval';
                            header('Location: login.php');
                            return;
                        } else {
                            $_SESSION['tourist_login'] = "Tourist";
                            header('Location: ../index.php');
                            return;
                        }
                    } else {
                        $_SESSION['error'] = 'Wrong Password';
                        header('Location: login.php');
                        return;
                    }
                }
            }
            ?>

            <div class="form-container tourist-container active">
                <form action="" method="post">
                    <div class="form-group">
                        <label class="form-label" for="tourist_email">Email Address</label>
                        <input type="email" class="form-control" name="tourist_email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="tourist_password">Password</label>
                        <input type="password" class="form-control" name="tourist_password" placeholder="Enter your password" required>
                    </div>
                    <div class="btn-group">
                        <button type="submit" name="tourist_login" class="btn btn-primary">Sign In</button>
                        <a href="../index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>

            <!-- Agency Login Form -->
            <?php
            //Log In Query..Agency
            if (isset($_POST['agency_login'])) {
                $email = htmlentities($_POST['agency_email']);
                $password = htmlentities($_POST['agency_password']);
                $agency_role = $_POST['agency_role'];

                if (empty($email) || empty($password) || empty($agency_role)) {
                    $_SESSION['error'] = 'Please Fill All Fields';
                    header('Location: login.php');
                    return;
                }

                if ($agency_role == "owner") {
                    $stmt = $pdo->prepare('SELECT * FROM agencies WHERE agency_email = :agency_email');
                    $stmt->execute([':agency_email'    => $email]);
                    $agency = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($email !== $agency['agency_email']) {
                        $_SESSION['error'] = 'Info is Wrong';
                        header('Location: login.php');
                        return;
                    } elseif ($email === $agency['agency_email']) {
                        if (password_verify($password, $agency['agency_password'])) {
                            $_SESSION['agency_id']     = $agency['agency_id'];
                            $_SESSION['agency_name']   = $agency['agency_name'];
                            $_SESSION['owner_firstname'] = $agency['owner_firstname'];
                            $_SESSION['agency_email']  = $agency['agency_email'];
                            $_SESSION['agency_status'] = $agency['agency_status'];

                            if ($_SESSION['agency_status'] == 'unapproved') {
                                $_SESSION['error'] = 'You need Admin\'s Approval';
                                header('Location: login.php');
                                return;
                            } else {
                                $_SESSION['agency_login']  = "AgencyOwner";
                                header('Location: ../agency');
                                return;
                            }
                        } else {
                            $_SESSION['error'] = 'Wrong Password';
                            header('Location: login.php');
                            return;
                        }
                    }
                } else {
                    $stmt = $pdo->prepare('SELECT * FROM agency_employees WHERE employee_email = :employee_email');
                    $stmt->execute([':employee_email'    => $email]);
                    $employee = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($email !== $employee['employee_email']) {
                        $_SESSION['error'] = 'Info is Wrong';
                        header('Location: login.php');
                        return;
                    } elseif ($email === $employee['employee_email']) {
                        if (password_verify($password, $employee['employee_password'])) {
                            $_SESSION['employee_id']        = $employee['employee_id'];
                            $_SESSION['agency_id']          = $employee['agency_id'];
                            $_SESSION['employee_firstname'] = $employee['employee_firstname'];
                            $_SESSION['role']               = $employee['role'];
                            $_SESSION['employee_email']     = $employee['employee_email'];

                            $stmt = $pdo->prepare('SELECT * FROM agencies WHERE agency_id = :agency_id');
                            $stmt->execute([':agency_id'    => $_SESSION['agency_id']]);
                            $agency = $stmt->fetch(PDO::FETCH_ASSOC);

                            $_SESSION['agency_name']    = $agency['agency_name'];
                            $_SESSION['agency_status']  = $agency['agency_status'];

                            if ($_SESSION['agency_status'] == 'unapproved') {
                                $_SESSION['error'] = 'You need Admin\'s Approval';
                                header('Location: login.php');
                                return;
                            } else {
                                $_SESSION['agency_login']  = "AgencyEmployee";
                                header('Location: ../agency');
                                return;
                            }
                        } else {
                            $_SESSION['error'] = 'Wrong Password';
                            header('Location: login.php');
                            return;
                        }
                    }
                }
            }
            ?>

            <div class="form-container agency-container">
                <form action="" method="post">
                    <div class="form-group">
                        <label class="form-label" for="agency_email">Email Address</label>
                        <input type="email" class="form-control" name="agency_email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sign In As</label>
                        <select name="agency_role" class="form-control form-select" required>
                            <option value="">Select your role</option>
                            <option value="owner">Owner</option>
                            <option value="manager">Manager</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="agency_password">Password</label>
                        <input type="password" class="form-control" name="agency_password" placeholder="Enter your password" required>
                    </div>
                    <div class="btn-group">
                        <button type="submit" name="agency_login" class="btn btn-primary">Sign In</button>
                        <a href="../index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Tab switching functionality
        const touristTab = document.querySelector('.tourist-tab');
        const agencyTab = document.querySelector('.agency-tab');
        const touristContainer = document.querySelector('.tourist-container');
        const agencyContainer = document.querySelector('.agency-container');

        touristTab.addEventListener('click', (e) => {
            e.preventDefault();
            // Switch active states
            touristTab.classList.add('active');
            agencyTab.classList.remove('active');
            touristContainer.classList.add('active');
            agencyContainer.classList.remove('active');
        });

        agencyTab.addEventListener('click', (e) => {
            e.preventDefault();
            // Switch active states
            agencyTab.classList.add('active');
            touristTab.classList.remove('active');
            agencyContainer.classList.add('active');
            touristContainer.classList.remove('active');
        });
    </script>
</body>

</html>

<?php
include '../layouts/footer.php';
?>
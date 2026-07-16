<?php
session_start();
include("db.php");

$errors=[];

if(isset($_POST['login'])){

    $email=trim($_POST['email']);
    $password=$_POST['password'];

    if(empty($email)){
        $errors[]="Email is required";
    }
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $errors[]="Invalid Email";
    }

    if(empty($password)){
        $errors[]="Password is required";
    }

    if(empty($errors)){

        $sql="SELECT * FROM users WHERE email='$email'";
        $result=mysqli_query($conn,$sql);

        if(mysqli_num_rows($result)==1){

            $user=mysqli_fetch_assoc($result);

            if(password_verify($password,$user['password'])){

                $_SESSION['id']=$user['id'];
                $_SESSION['name']=$user['name'];
                $_SESSION['email']=$user['email'];

                // تحديد إذا كان المستخدم Admin
                if($user['email'] == "admin@gmail.com"){
                    $_SESSION['admin'] = true;
                }else{
                    $_SESSION['admin'] = false;
                }

                header("Location: index2.php");
                exit();

            }else{
                $errors[]="Incorrect password";
            }

        }else{
            $errors[]="Email does not exist";
        }

    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Booking - Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-primary bg-gradient">

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-6 col-lg-5">

            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-body p-5">

                    <div class="text-center mb-4">
                        <i class="bi bi-car-front-fill text-primary" style="font-size:65px;"></i>

                        <h2 class="fw-bold mt-3">Car Booking</h2>

                        <p class="text-muted">
                            Login to your account
                        </p>
                    </div>

                    <form action="" method="POST">

                        <?php
                        if(!empty($errors)){
                        ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php
                                foreach($errors as $error){
                                    echo "<li>$error</li>";
                                }
                                ?>
                            </ul>
                        </div>
                        <?php
                        }
                        ?>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope-fill"></i>
                                </span>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    value="<?php if(isset($email)) echo htmlspecialchars($email); ?>">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Enter your password">
                            </div>
                        </div>

                        <button class="btn btn-primary w-100 py-2" name="login">
                            <i class="bi bi-box-arrow-in-right"></i>
                           
                            login
                        </a>
                        </button>

                    </form>

                    <hr>

                    <p class="text-center mb-0">
                        Don't have an account?
                        <a href="register.php" class="text-decoration-none fw-semibold">
                            Register
                        </a>
                    </p>

                </div>

            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
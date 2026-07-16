<?php
include("db.php");

$errors=[];

if(isset($_POST['register'])){

    $name=trim($_POST['name']);
    $email=trim($_POST['email']);
    $phone=trim($_POST['phone']);
    $password=$_POST['password'];
    $confirm_password=$_POST['confirm_password'];

    // Validation
    if(empty($name)){
        $errors[]="Name is required";
    }

    if(empty($email)){
        $errors[]="Email is required";
    }
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $errors[]="Invalid Email";
    }

    if(empty($phone)){
        $errors[]="Phone is required";
    }

    if(empty($password)){
        $errors[]="Password is required";
    }

    if(empty($confirm_password)){
        $errors[]="Confirm Password is required";
    }

    if($password!=$confirm_password){
        $errors[]="Passwords do not match";
    }

    // لو مفيش أخطاء
    if(empty($errors)){

        $check=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check)>0){

            $errors[]="Email already exists";

        }else{

            $hash=password_hash($password,PASSWORD_DEFAULT);

            $insert=mysqli_query($conn,"INSERT INTO users(name,email,phone,password)
            VALUES('$name','$email','$phone','$hash')");

            if($insert){
                header("Location: login.php");
                exit();
            }else{
                $errors[]="Something went wrong";
            }

        }

    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Booking - Register</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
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
                            Create your account to start booking your trips.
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
                            <label class="form-label">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-person-fill"></i>
                                </span>
                                <input type="text" name="name" value="<?php if(isset($name)) echo htmlspecialchars($name); ?>" class="form-control" placeholder="Enter your name">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope-fill"></i>
                                </span>
                                <input type="email" name="email" value="<?php if(isset($email)) echo htmlspecialchars($email); ?>" class="form-control" placeholder="Enter your email">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-telephone-fill"></i>
                                </span>
                                <input type="text" name="phone" value="<?php if(isset($phone)) echo htmlspecialchars($phone); ?>" class="form-control" placeholder="Enter your phone">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input type="password" name="password" class="form-control" placeholder="Password">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-shield-lock-fill"></i>
                                </span>
                                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password">
                            </div>
                        </div>

                        <button class="btn btn-primary w-100 py-2" name="register">
                            <i class="bi bi-person-plus-fill"></i>
                            Register
                        </button>

                    </form>

                    <hr>

                    <p class="text-center mb-0">
                        Already have an account?
                        <a href="login.php" class="text-decoration-none fw-semibold">
                            Login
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
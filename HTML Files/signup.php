<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS Files/signup.css">
    <title>Sign In/Sign Up Page | Dan Aleko</title>

    <!-- boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
</head>

<body>
    <div class="login-container">
        
        <div class="signup-form" id="signupForm">
            <h1>Create An Account</h1>
            <?php if (isset($_GET['error'])) { ?>
     		<p class="error"><?php echo $_GET['error']; ?></p>
     	<?php } ?>
            <div class="social-icons">
                <a href="https://accounts.google.com/v3/signin/identifier?authuser=0&continue=http%3A%2F%2Fsupport.google.com%2Fanswer%2F2451065%3Fhl%3Den&ec=GAlAdQ&hl=en&flowName=GlifWebSignIn&flowEntry=AddSession&dsh=S-1475752482%3A1712670500833048&theme=mn&ddm=0" class="icon"><i class='bx bxl-google-plus'></i></a>
                <a href="https://web.facebook.com" class="icon"><i class='bx bxl-facebook'></i></a>
                <a href="https://github.com" class="icon"><i class='bx bxl-github'></i></a>
                <a href="https://www.linkedin.com" class="icon"><i class='bx bxl-linkedin'></i></a>
            </div>
            <div class="form-message-container">
                <span>Or use your email for registration</span>
            </div>

            <form action="abc.php" method="POST">
                <input type="text" placeholder="First Name" name="firstname">
		<input type="text" placeholder="Last Name" name="lastname">
                <input type="email" placeholder="Email" name="email">
                <input type="password" placeholder="Password" name="pass">
                <button>Sign Up</button>
            </form>
            <p>Already have an account? <a href="login.php" id="showLogin">Log In</a></p>
        </div>
    </div>
</body>

</html>
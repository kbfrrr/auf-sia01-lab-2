<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
           <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class = "bg-dark text-white d-flex align-items-center justify-content-center min-vh-100">
    <div class = "container">
        <div class = "text-center">
    <h2>Create Account</h2>
</div>
    <?php if (isset($_GET['error'])): ?>
        <p style="color: red;"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <form action="register.php" method="POST">
        <label>Full Name:</label><br>
        <input type="text" name="fullname" class="form-control" required><br>

        <label>Email Address:</label><br>
        <input type="email" name="email" class="form-control" required><br>

        <label>Username:</label><br>
        <input type="text" name="username" class="form-control" required><br>

        <label>Password:</label><br>
        <input type="password" name="password" class="form-control" required><br><br>
<div class="d-flex justify-content-center">
    <button type="submit" class="btn btn-warning">Register</button>
</div>
    </form>
    <div class = "text-center">
        <p>Have an Account?
        <a href="login-form.php">Log in</a>
    </p>
    </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>
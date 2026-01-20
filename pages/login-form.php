<!DOCTYPE html>
<html>
   <head>
      <title>Login</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
   </head>
   <body class = "bg-dark text-light">
      </head>
      <body class = "bg-dark text-light">
         <div class="container d-flex align-items-center justify-content-center min-vh-100">
            <?php if (isset($_GET['success'])): ?>
            <script>alert("Registration successful! Please login.");</script>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
            <script>alert("<?php echo htmlspecialchars($_GET['error']); ?>");</script>
            <?php endif; ?>
            <div class = "container col-8">
               <form action="login.php" method="POST">
                  <div class="col-12">
                     <div class = "text-center">
                        <h2>Log in to your Account</h2>
                     </div>
                     <div class="row mb-3">
                        <label>Email</label><br>
                        <input type="email" name="email" class="form-control" required><br>
                     </div>
                     <div class="row mb-3">
                        <label>Password</label><br>
                        <input type="password" name="password" class="form-control" required><br>
                     </div>
                     <div class="d-flex flex-column align-items-center">
                        <button type="submit" class="btn btn-warning px-5">Login</button>
                        <p class="mt-3 text-white">
                           Don't have an Account? 
                           <a href="registration-form.php" class="text-info text-decoration-none">Create Account</a>
                        </p>
                     </div>
                  </div>
               </form>
            </div>
            <div class = "text-center"></div>
         </div>
   </body>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>
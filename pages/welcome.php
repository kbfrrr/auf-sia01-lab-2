<?php
   session_start();
   
   if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
       header("Location: login-form.php?error=Unauthorized access.");
       exit();
   }
   include '../database/db.php';
   $result = $conn->query("SELECT id, fullname, username, email, created_at FROM users");
   ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
   <body class = "p-4 bg-dark text-light">
      <h2>Dashboard</h2>
      <!--<p>Status:<strong>Logged In</strong>.</p>-->
      <p class = "ms-2">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
      <br>
      <h4>User's Details</h4>
      <p class = "ms-2">Email: <?php echo htmlspecialchars($_SESSION['email']); ?></p>
      <p class = "ms-2">Fullname: <?php echo htmlspecialchars($_SESSION['fullname']); ?></p>
      <p class = "ms-2">Last logged in: <?php echo htmlspecialchars($_SESSION['login_time'] ?? 'Just now'); ?></p>
      <form action="logout.php" method="POST">
         <button type="submit" class="btn btn-warning">Log Out</button>
      </form>
      <br>
      <br>
      <br>
      <div class = "p-5 border">
         <h2>Registered Users</h2>
         <table class="table table-dark table-striped border text-center">
            <thead class = "table-secondary">
               <tr>
                  <th>Full Name</th>
                  <th>Username</th>
                  <th>Email</th>
               </tr>
            </thead>
            <tbody>
               <?php if ($result->num_rows > 0): ?>
               <?php while($row = $result->fetch_assoc()): ?>
               <tr>
                  <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                  <td><?php echo htmlspecialchars($row['username']); ?></td>
                  <td><?php echo htmlspecialchars($row['email']); ?></td>
               </tr>
               <?php endwhile; ?>
               <?php else: ?>
               <tr>
                  <td colspan="5">No users found.</td>
               </tr>
               <?php endif; ?>
            </tbody>
         </table>
      </div>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
   </body>
</html>
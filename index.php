<?php
session_start();
print_r($_SESSION);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Index Page</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Welcome, <?php echo $_SESSION['user']; ?> 👋</h1>
        <p>You are logged in successfully.</p>

        <button class="btn btn-danger">TEST BUTTON</button>
        <br><br>
        <a href="logout.php" class="btn btn-secondary">Logout</a>
    </div>
</body>
</html>

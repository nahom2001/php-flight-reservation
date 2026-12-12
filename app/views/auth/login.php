<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=`device-width`, initial-scale=1.0">
    <title>Login Page</title>
</head>
<body>
    <?php if (!empty($error)): ?>
        <p><?php echo htmlspecialchars($error)?></p>
    <?php endif ?>
    <form action="?page=auth&action=login" method="POST">
        <label for="email">Email</label>
        <input type="email" name="email" required> <br><br>
        <label for="password">Password</label>
        <input type="password" name="password"> <br><br>
        <label for="submit"></label>
        <input type="submit" name="submit">
    </form>
    <br><br>
    <a href="?page=auth&action=register">Register</a>
    
</body>
</html>
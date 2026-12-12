<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=`device-width`, initial-scale=1.0">
    <title>SignUp Page</title>
</head>
<body>
    <?php if (!empty($error)): ?>
        <p><?php echo htmlspecialchars($error)?></p>
    <?php endif ?>
    <form action="?page=auth&action=register" method="POST">
        <label for="name">Name</label>
        <input type="text" name="name"> <br><br>
        <label for="email">Email</label>
        <input type="text" name="email"> <br><br>
        <label for="password">Password</label>
        <input type="password" name="password"> <br><br>
        <label for="submit"></label>
        <input type="submit" name="submit">
    </form>
    <br><br>
    <a href="?page=auth&action=login">Login</a>
    
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head><title>Welcome to the City Library</title></head>
    
<body>
<h1>Welcome to the City Library</h1>
<h3>Please log into the system to continue</h3>
<form action="welcome.php" method="POST">
    Username: <input type="text" name="userid">
    <br><br>
    Password: <input type="password" name="password">
    <br><br>
    Don't have an account yet? Sign up <a href="signup.php">here</a>.
    <br><br>
    <input type="reset" value="clear">
    <input type = "submit" value="login">
</form>

</body>
</html>
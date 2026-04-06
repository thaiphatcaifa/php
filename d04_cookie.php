<?php
$username = "visitor";
$password = "123";
if (isset($_COOKIE["user"])) {
    $username = $_COOKIE["user"];
    $password = $_COOKIE["pass"];
} 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cookie-demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container">
        <h2>Cookie Demo</h2>
        <hr>

        <div class="col-md-4">
            <form method="post" action="d04_cookie_save.php">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username"
                        name="username"
                        value="<?php echo $username; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password"
                        name="password"
                        value="<?php echo $password; ?>" required>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="rememberMe" name="rememberMe" checked value="true">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary" name="btnLogin">login</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </form>

        </div>
    </div>
</body>

</html>
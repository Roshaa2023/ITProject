<?php
$name = 'Rashad';
$db_email = "rashad@gmail.com";
$db_password = "rashad12345";


$error = '';
$success = '';
$email = '';
$password = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(htmlspecialchars($_POST['email']));
    $password = trim(htmlspecialchars($_POST['password']));

    if (!$email || !$password) {
        $error = "Email or Password cannot be empty!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email incorrect!";
    } elseif ($email === $db_email && $password === $db_password) {
        $success = "Welcome $name!";
        header("Location: index.php");
        exit;
    } else {
        $error = "Email or Password is incorrect!";
    }
}
?>
<center style="margin: 10%">
    <div class="container" style="margin: 10%;background-color: black">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo '<pre>' . $error . '</pre>'; ?></div>
        <?php elseif ($success): ?>
            <div class="alert alert-success"><?php echo '<pre>' . $success . '</pre>'; ?></div>
        <?php endif; ?>
<center>
        <form action="" method="POST">
            <div class="row align-items-center py-3">
                <div class="col-md-3 ps-5">
                    <h6 class="mb-0">Email</h6>
                </div>
                <div class="col-md-9 pe-5">
                    <input style="background-color: white" value="<?php echo htmlspecialchars($email); ?>" name="email" type="email" class="form-control form-control-lg" placeholder="example@gmail.com" />
                </div>
            </div>
            <div class="row align-items-center py-3">
                <div class="col-md-3 ps-5">
                    <h6 class="mb-0">Password</h6>
                </div>
                <div class="col-md-9 pe-5">
                    <input style="background-color: white" name="email" value="<?php echo htmlspecialchars($password); ?>" type="password" class="form-control form-control-lg" placeholder="***********" />
                </div>
            </div>
            <div style="text-align: right">
                <a href="index.php?page=register">Qeydiyyatdan Keç</a>
               <button type="submit" class="btn btn-success" style="width: 20%;background-color: red">Daxil Ol</button>
            </div>
        </form>
</center>
    </div>
</center>
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<?php
session_start();

echo '<pre>';
if (isset($_POST['name'] , $_POST['email'] , $_POST['password2'])){
    $file = fopen('pages/register.txt','a');
    $date = date('Y-m-d H:i:s') . "\n"
        . "Ad : " . $_SESSION['name'] = $_POST['name'] . "\n"
        . "email : " . $_SESSION['email'] = $_POST['email'] . "\n"
        . "password : " . $_SESSION['password'] = $_POST['password2'] . "\n\n";
        fwrite($file, $date);
        fclose($file);
}
echo '</pre>';
?>

<section style="background-color: black" class="vh-100" style="background-color: #eee;">
    <div style="background-color: black" class="container h-100">
        <div style="background-color: black" class="row d-flex justify-content-center align-items-center h-100">
            <div style="background-color: black" class="col-lg-12 col-xl-11">
                <div class="card text-black" style="border-radius: 25px; color: red">
                    <div style="background-color: black" class="card-body p-md-5">
                        <div style="background-color: black" class="row justify-content-center">
                            <div style="background-color: black" class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">

                                <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Qeydiyyat</p>

                                <form action="index.php?page=login" method="POST" style="background-color: black" class="mx-1 mx-md-4">

                                    <div style="background-color: black" class="d-flex flex-row align-items-center mb-4">
                                        <i style="color: red" class="fas fa-user fa-lg me-3 fa-fw"></i>
                                        <div style="background-color: black" data-mdb-input-init class="form-outline flex-fill mb-0">
                                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter name" />
                                            <label style="color: red" class="form-label" for="name">Ad</label>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-row align-items-center mb-4">
                                        <i style="color: red" class="fas fa-envelope fa-lg me-3 fa-fw"></i>
                                        <div data-mdb-input-init class="form-outline flex-fill mb-0">
                                            <input type="email" name="email" id="email" class="form-control" placeholder="Enter @email" />
                                            <label style="color: red" class="form-label" for="email">Email</label>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-row align-items-center mb-4">
                                        <i style="color: red" class="fas fa-lock fa-lg me-3 fa-fw"></i>
                                        <div data-mdb-input-init class="form-outline flex-fill mb-0">
                                            <input type="password" name="password1" class="form-control" id="password1" placeholder="Enter password"/>
                                            <label style="color: red" class="form-label" for="password1">Şifrə</label>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-row align-items-center mb-4">
                                        <i style="color: red" class="fas fa-key fa-lg me-3 fa-fw"></i>
                                        <div data-mdb-input-init class="form-outline flex-fill mb-0">
                                            <input type="password" name="password2" class="form-control" id="password2" placeholder="Enter password"/>
                                            <label style="color: red" class="form-label" for="password2">Şifrəni təsdiqlə</label>
                                        </div>
                                    </div>

                                    <div class="form-check d-flex justify-content-center mb-5">
                                        <input class="form-check-input me-2" type="checkbox" value="" id="form2Example3c" />
                                        <label class="form-check-label" for="form2Example3" style="color: red">
                                            I agree all statements in <a href="#!">Terms of service</a>
                                        </label>
                                    </div>
                                    <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                                        <button id="btnRegister" type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg">Qeydiyyatdan Keç</button>
                                        <a style="margin-left: 10%" href="index.php?page=login">Daxil Ol</a>
                                    </div>

                            </div>
                            <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">

                                <img src="https://i.pinimg.com/736x/d6/a6/92/d6a692fc1e0489955e2b4ed4ae742c76.jpg"
                                     class="img-fluid" alt="Sample image">
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- Footer Start -->
<div class="container-fluid bg-secondary text-light footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-4 col-md-6">
                <h4 class="text-uppercase mb-4">Əlaqə Saxlayın</h4>
                <div class="d-flex align-items-center mb-2">
                    <div class="btn-square bg-dark flex-shrink-0 me-3">
                        <span class="fa fa-map-marker-alt text-primary"></span>
                    </div>
                    <span>Bakı , Azərbaycan</span>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <div class="btn-square bg-dark flex-shrink-0 me-3">
                        <span class="fa fa-phone-alt text-primary"></span>
                    </div>
                    <span>+994(55)555-25-17</span>
                </div>
                <div class="d-flex align-items-center">
                    <div class="btn-square bg-dark flex-shrink-0 me-3">
                        <span class="fa fa-envelope-open text-primary"></span>
                    </div>
                    <span>hesenovresad362@gmail.com</span>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <h4 class="text-uppercase mb-4">Sürətli bağlantılar</h4>
                <a class="btn btn-link" href="index.php?page=about">Haqqımızda</a>
                <a class="btn btn-link" href="index.php?page=contact">Bizimlə əlaqə saxlayın</a>
                <a class="btn btn-link" href="index.php?page=services">Xidmətlərimiz</a>
                <a class="btn btn-link" href="">Qaydalar və Şərt</a>
                <a class="btn btn-link" href="index.php?page=contact">Dəstək</a>
            </div>
            <div class="col-lg-4 col-md-6">
                <h4 class="text-uppercase mb-4">Xəbər bülleteni</h4>
<!--                --><?php
//                if ($_SERVER['REQUEST_METHOD']===POST){
//                    $email = isset($_POST['email']) ? $_POST['email'] : '';
//                }
//
//                ?>
                <div class="position-relative mb-4">
                    <form action="" method="POST">
                    <input class="form-control border-0 w-100 py-3 ps-4 pe-5" type="text" name="email" placeholder="example@email">
                    <button type="button" id="btn btn-onclik" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">Göndər</button>
                    </form>
                </div>
                <div class="d-flex pt-1 m-n1">
                    <a class="btn btn-lg-square btn-dark text-primary m-1" href="https://twitter.com"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-lg-square btn-dark text-primary m-1" href="https://facebook.com"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-lg-square btn-dark text-primary m-1" href="https://youtube.com"><i class="fab fa-youtube"></i></a>
                    <a class="btn btn-lg-square btn-dark text-primary m-1" href="https://linkedin.com"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a class="border-bottom" href="#"><?=APP_NAME?></a> , Bütün hüquqlar qorunur.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                    Designed By <a class="border-bottom" href="https://htmlcodex.com"><?=APP_AUTHOR?></a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->


<!-- Back to Top -->
<a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php APP_URL ?>/assets/lib/wow/wow.min.js"></script>
<script src="<?php APP_URL ?>/assets/lib/easing/easing.min.js"></script>
<script src="<?php APP_URL ?>/assets/lib/waypoints/waypoints.min.js"></script>
<script src="<?php APP_URL ?>/assets/lib/owlcarousel/owl.carousel.min.js"></script>

<!-- Template Javascript -->
<script src="<?php APP_URL ?>/assets/js/main.js"></script>
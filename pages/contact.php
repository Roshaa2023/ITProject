<section class="vh-100" style="background-color: black">
    <div class="container h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-xl-9">

                <h1 style="background-color: black" class="text-white mb-4">Istədiyiniz sifariş üçün müraciyyət edin</h1>

                <div style="border-radius: 15px;background-color: black" class="card">
                    <form  action="" method="POST" enctype="multipart/form-data">
                        <form class="card-body" enctype="multipart/form-data">
                            <div style="background-color: black" class="row align-items-center pt-4 pb-3">
                                <div class="col-md-3 ps-5">
                                    <h6 style="color: red" class="mb-0">A.S.A</h6>
                                </div>
                                <div class="col-md-9 pe-5">
                                    <input style="background-color: white" name="full_name" type="text" placeholder="Ad, Soyad, Ata adı" class="form-control form-control-lg" />
                                </div>
                            </div>
                            <hr class="mx-n3">
                            <div class="row align-items-center py-3">
                                <div class="col-md-3 ps-5">
                                    <h6 style="color: red" class="mb-0">Email</h6>
                                </div>
                                <div class="col-md-9 pe-5">
                                    <input style="background-color: white" name="email" type="email" class="form-control form-control-lg" placeholder="example@gmail.com" />
                                </div>
                            </div>
                            <hr class="mx-n3">
                            <div style="background-color: black" class="row align-items-center py-3">
                                <div class="col-md-3 ps-5">
                                    <h6 style="color: red" class="mb-0">Mövzu</h6>
                                </div>
                                <div style="background-color: black" class="col-md-9 pe-5">
                                    <textarea style="background-color: white" name="content" class="form-control" rows="3" placeholder="Mövzu haqqında mətin yaz..."></textarea>
                                </div>
                            </div>
                            <hr class="mx-n3">
                            <div class="row align-items-center py-3">
                                <div class="col-md-3 ps-5">
                                    <h6 style="color: red" class="mb-0">Vəsiqəni yüklə</h6>
                                </div>
                                <div class="col-md-9 pe-5">
                                    <input style="background-color: white" class="form-control form-control-lg" id="formFileLg" type="file" name="file_fin" value="file[]" multiple />
                                    <div class="small text-muted mt-2">Vəsiqə/Vəsiqə-nizi və ya hər hansı digər müvafiq faylı yükləyin. Maks fayl
                                        ölçüsü 50 MB</div>
                                </div>
                            </div>
                            <hr class="mx-n3">
                            <div style="text-align: right" class="px-5 py-4">
                                <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg">Göndər</button>
                            </div>
                        </form>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>


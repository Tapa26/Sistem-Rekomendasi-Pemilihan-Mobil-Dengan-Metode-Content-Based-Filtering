<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/style.css">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="/assets/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <title><?= $title; ?></title>
</head>

<body style="background-color: #f1f1f1">
    <div class="container border-top border-danger border-5 my-3">
        <div class="row mt-5 mb-3 shadow p-3" style="background-color:rgb(199, 199, 199)">
            <h3 class="text-center mb-3"><a href="/pages/login" class="text-dark">Rekomendasi Mobil Luxury Toys</a></h3>

            <form action="/pages" method="POST" enctype="multipart/form-data" class="mt-1">
                <?= csrf_field(); ?>
                <input type="hidden" name="nama" value="<?= $nama; ?>">
                <input type="hidden" name="alamat" value="<?= $alamat; ?>">
                <input type="hidden" name="notel" value="<?= $notel; ?>">
                <input type="hidden" name="email" value="<?= $email; ?>">

                <div class=" text-center">
                    <button type="submit" class="btn btn-danger rounded-0 px-5 btn-sm">Kembali</button>
                </div>
            </form>
        </div>

        <br><br>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($AlternatifModel as $produk): ?>
                <div class="col">
                    <div class="card h-100 border-0" style="background-color: #f1f1f1;">
                        <img src="/image/produk/<?= $produk['gambar']; ?>" class="card-img-top gambar_produk_home mx-auto">
                        <div class="card-body">
                            <h5 class="card-title"><?= $produk['nama_alternatif']; ?></h5>
                            <!-- <p class="card-text">Harga mulai</p> -->
                            <h5 class="card-title">Rp<?= number_format($produk['harga'], 0, ",", "."); ?></h5>
                        </div>
                        <div class="card-footer" style="background-color: #f1f1f1;">
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal<?= $produk['id_alternatif']; ?>">
                                Selengkapnya
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="exampleModal<?= $produk['id_alternatif']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog  modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel"><?= $produk['nama_alternatif']; ?></h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <img src="/image/produk/<?= $produk['gambar']; ?>" class="gambar_produk_home mx-auto mb-3">
                                <table>
                                    <tr>
                                        <td>Mesin</td>
                                        <td>:</td>
                                        <td><?= $produk['performa']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Warna</td>
                                        <td>:</td>
                                        <td><?= $produk['aksel']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Brand</td>
                                        <td>:</td>
                                        <td><?= $produk['efisiensi']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Mobil</td>
                                        <td>:</td>
                                        <td><?= $produk['handling']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Seat</td>
                                        <td>:</td>
                                        <td><?= $produk['pajak']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Harga</td>
                                        <td>:</td>
                                        <td>Rp<?= number_format($produk['harga'], 0, ",", "."); ?></td>
                                    </tr>
                                </table>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div><br><br><br><br>
    </div>

    <!-- Footer -->
    <footer class="text-center text-lg-start text-muted pt-3" style="background-color: #161A30;">
        <!-- Copyright -->
        <div class="text-center p-4 text-light border-top border-light" style="background-color: #161A30;">
            <a class="fw-bold text-light" href="/">Luxury Toys</a>
        </div>
        <!-- Copyright -->
    </footer>
    <!-- Footer -->

    <!-- Scrool Up -->
    <button onclick="topFunction()" id="myBtn" title="Go to top"><i class="fa-solid fa-angle-up"></i></button>
    <script>
        let mybutton = document.getElementById("myBtn");
        let navbar_template = document.getElementById("navbar_template");

        window.onscroll = function() {
            scrollFunction()
        };

        function scrollFunction() {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                mybutton.style.display = "block";
                navbar_template.style.backgroundColor = "#161A30";
                navbar_template.style.transition = "background-color 600ms linear"
            } else {
                mybutton.style.display = "none";
                navbar_template.style.backgroundColor = "#00000000";
                navbar_template.style.transition = "background-color 600ms linear"
            }
        }

        function topFunction() {
            document.body.scrollTop = 0;
            document.documentElement.scrollTop = 0;
        }
    </script>
    <!-- Scrool Up -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>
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
            <h3 class="text-center mb-3">Luxury Toys</h3>

            <form action="/pages/cariproduk" method="POST" enctype="multipart/form-data" class="mt-1">
                <?= csrf_field(); ?>

                <div class="row mb-3">
                    <label for="nama" class="col-sm-2 col-form-label"><b>Nama</b></label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control search text-capitalize" name="nama" value="<?= $nama; ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="alamat" class="col-sm-2 col-form-label"><b>Alamat</b></label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control search text-capitalize" name="alamat" value="<?= $alamat; ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="notel" class="col-sm-2 col-form-label"><b>Telepon</b></label>
                    <div class="col-sm-10">
                        <input type="number" class="form-control search" name="notel" value="<?= $notel; ?>" required min="0" step="1">
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="email" class="col-sm-2 col-form-label"><b>E-mail</b></label>
                    <div class="col-sm-10">
                        <input type="email" class="form-control search" name="email" value="<?= $email; ?>" required>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <label for="performa" class="col-sm-2 col-form-label"><b>Mesin</b></label>
                    <div class="col-sm-10">
                        <select class="form-select" aria-label="Default select example" name="performa">
                            <?php if ($performa != null) : ?>
                                <option value="<?= $performa; ?>" selected><?= $performa; ?></option>
                            <?php else : ?>
                                <option disabled selected>Pilih Mesin</option>
                            <?php endif; ?>
                            <?php foreach ($performa_data as $performaList) : ?>
                                <option value="<?= $performaList["performa"]; ?>"><?= $performaList["performa"]; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="aksel" class="col-sm-2 col-form-label"><b>Warna</b></label>
                    <div class="col-sm-10">
                        <select class="form-select" aria-label="Default select example" name="aksel">
                            <?php if ($aksel != null) : ?>
                                <option value="<?= $aksel; ?>" selected><?= $aksel; ?></option>
                            <?php else : ?>
                                <option disabled selected>Pilih Warna</option>
                            <?php endif; ?>
                            <?php foreach ($aksel_data as $akselList) : ?>
                                <option value="<?= $akselList["aksel"]; ?>"><?= $akselList["aksel"]; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="efisiensi" class="col-sm-2 col-form-label"><b>Brand</b></label>
                    <div class="col-sm-10">
                        <select class="form-select" aria-label="Default select example" name="efisiensi">
                            <?php if ($efisiensi != null) : ?>
                                <option value="<?= $efisiensi; ?>" selected><?= $efisiensi; ?></option>
                            <?php else : ?>
                                <option disabled selected>Pilih Brand</option>
                            <?php endif; ?>
                            <?php foreach ($efisiensi_data as $efisiensiList) : ?>
                                <option value="<?= $efisiensiList["efisiensi"]; ?>"><?= $efisiensiList["efisiensi"]; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="handling" class="col-sm-2 col-form-label"><b>Jenis Mobil</b></label>
                    <div class="col-sm-10">
                        <select class="form-select" aria-label="Default select example" name="handling">
                            <?php if ($handling != null) : ?>
                                <option value="<?= $handling; ?>" selected><?= $handling; ?></option>
                            <?php else : ?>
                                <option disabled selected>Pilih Jenis Mobil</option>
                            <?php endif; ?>
                            <?php foreach ($handling_data as $handlingList) : ?>
                                <option value="<?= $handlingList["handling"]; ?>"><?= $handlingList["handling"]; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="pajak" class="col-sm-2 col-form-label"><b>Jumlah Seat</b></label>
                    <div class="col-sm-10">
                        <select class="form-select" aria-label="Default select example" name="pajak">
                            <?php if ($pajak != null) : ?>
                                <option value="<?= $pajak; ?>" selected><?= $pajak; ?></option>
                            <?php else : ?>
                                <option disabled selected>Pilih Jumlah Seat</option>
                            <?php endif; ?>
                            <?php foreach ($pajak_data as $pajakList) : ?>
                                <option value="<?= $pajakList["pajak"]; ?>"><?= $pajakList["pajak"]; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="harga" class="col-sm-2 col-form-label"><b>Harga</b></label>
                    <div class="col-sm-10">
                        <select class="form-select" aria-label="Default select example" name="harga">
                            <option disabled selected>Pilih Harga</option>
                            <option value="200000000">Rp200.000.000</option>
                            <option value="500000000">Rp500.000.000</option>
                            <option value="1000000000">Rp1.000.000.000</option>
                            <option value="2000000000">Rp2.000.000.000</option>
                            <option value="3000000000">Rp3.000.000.000</option>
                            <option value="4000000000">Rp4.000.000.000</option>
                            <option value="5000000000">Rp5.000.000.000</option>
                            <option value="6000000000">Rp6.000.000.000</option>
                            <option value="7000000000">Rp7.000.000.000</option>
                            <option value="8000000000">Rp8.000.000.000</option>
                            <option value="9000000000">Rp9.000.000.000</option>
                            <option value="10000000000">Rp10.000.000.000</option>
                            <option value="11000000000">Rp11.000.000.000</option>
                            <option value="12000000000">Rp12.000.000.000</option>
                            <option value="13000000000">Rp13.000.000.000</option>
                            <option value="14000000000">Rp14.000.000.000</option>
                            <option value="15000000000">Rp15.000.000.000</option>
                            <option value="16000000000">Rp16.000.000.000</option>
                            <option value="17000000000">Rp17.000.000.000</option>
                            <option value="18000000000">Rp18.000.000.000</option>
                            <option value="19000000000">Rp19.000.000.000</option>
                            <option value="20000000000">Rp20.000.000.000</option>
                        </select>
                    </div>
                </div>

                <div class=" text-center">
                    <button type="submit" class="btn btn-danger rounded-0 px-5">Cari</button>
                </div>
            </form>
        </div>
        <?php if ($hasilada == true): ?>
            <br><br>
            <h3 class="mt-5 text-center text-secondary">Produk Kami</h3>
            <hr>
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
        <?php elseif ($hasilada == false): ?>
            <h3 class="mt-5">Tidak tersedia produk seperti yang anda cari!</h3>
            <hr><br><br><br><br><br><br><br><br><br><br><br><br><br>
        <?php endif; ?>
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
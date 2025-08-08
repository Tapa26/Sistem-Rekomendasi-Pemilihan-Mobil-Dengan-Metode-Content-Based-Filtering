<?= $this->extend('layout/template_admin'); ?>

<?= $this->section('content_admin'); ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Dashboard</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="/admin/">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
        <hr>
    </div>
</div>

<!-- Main content -->
<div class="content">
    <div class="container-fluid">

        <div class="row row-cols-1 row-cols-md-2 g-4">
            <div class="col">
                <div class="small-box" style="background-color: #dddddd;">
                    <div class="inner text-dark">
                        <h3><?php echo count($AlternatifModel); ?></h3>
                        <p class="fw-bold">Mobil</p>
                    </div>
                    <div class="icon">
                        <i class="nav-icon fa-solid fa-car"></i>
                    </div>
                    <a href="/admin/alternatif" class="small-box-footer text-dark"><i class="fa-solid fa-circle-info"></i></a>
                </div>
            </div>
            <div class="col">
                <div class="small-box" style="background-color: #dddddd;">
                    <div class="inner text-dark">
                        <h3><?php echo count($LogRekomendasiModel); ?></h3>
                        <p class="fw-bold">Log Rekomendasi</p>
                    </div>
                    <div class="icon">
                        <i class="nav-icon fa-solid fa-gear"></i>
                    </div>
                    <a href="/admin/hasil" class="small-box-footer text-dark"><i class="fa-solid fa-circle-info"></i></a>
                </div>
            </div>
        </div>

        <?php if ($LogRekomendasiModel != null) : ?>
            <h1 class="mt-3 fs-3">Log Rekomendasi Terbaru</h1>
            <hr>

            <table class="table table-hover">
                <thead class="table-secondary">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Nama</th>
                        <th class="text-center">Alamat</th>
                        <th class="text-center">Telepon</th>
                        <th class="text-center">E-mail</th>
                        <th style="width: 2%;">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($LogRekomendasiModel as $log) : ?>
                        <?php if ($i < 6) : ?>
                            <tr>
                                <td class=" text-center"><?= $i++; ?></td>
                                <td class="text-center"><?= $log['nama']; ?></td>
                                <td class="text-center"><?= $log['alamat']; ?></td>
                                <td class="text-center"><?= $log['notel']; ?></td>
                                <td class="text-center"><?= $log['email']; ?></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#w<?= $log['id_log_aktivitas']; ?>klik">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php foreach ($LogRekomendasiModel as $log) : ?>
                <div class="modal fade" id="w<?= $log['id_log_aktivitas']; ?>klik" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel"></h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <h5>Detail Rekomendasi :</h5>
                                <table>
                                    <tr>
                                        <td>Nama</td>
                                        <td>: <?= $log['nama']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Alamat</td>
                                        <td>: <?= $log['alamat']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>No. Telepon</td>
                                        <td>: <?= $log['notel']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Email</td>
                                        <td>: <?= $log['email']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Waktu</td>
                                        <td>: <?= $log['waktu']; ?></td>
                                    </tr>
                                </table>

                                <br>
                                <h5>Kriteria Rekomendasi :</h5>
                                <table>
                                    <tr>
                                        <td>Mesin</td>
                                        <td>: <?= $log['mesin']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Warna</td>
                                        <td>: <?= $log['warna']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Brand</td>
                                        <td>: <?= $log['brand']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Mobil</td>
                                        <td>: <?= $log['jenis_mobil']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Seat</td>
                                        <td>: <?= $log['jumlah_seat']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Harga</td>
                                        <td>: Rp<?= number_format($log['harga'], 0, ",", "."); ?>k</td>
                                    </tr>
                                </table>

                                <br>
                                <h5>Hasil Rekomendasi :</h5>

                                <?php $iii = 1; ?>
                                <?php foreach ($LogHasilModel as $loghasil) : ?>
                                    <?php if ($log['id_log_aktivitas'] == $loghasil['id_log_aktivitas']) : ?>
                                        <?php foreach ($AlternatifModel as $alternatif) : ?>
                                            <?php if ($alternatif['id_alternatif'] == $loghasil['id_alternatif']) : ?>
                                                <?= $iii++ . ". " . $alternatif['nama_alternatif']; ?>
                                                <br>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>

<?= $this->endSection(''); ?>
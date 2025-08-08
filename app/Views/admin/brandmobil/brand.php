<?= $this->extend('layout/template_admin'); ?>

<?= $this->section('content_admin'); ?>

<div class="row row-cols-1 row-cols-md-2 g-0">
    <div class="col p-3">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Brand</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <a href="/admin/create_brand">
                                <button type="button" class="btn btn-primary btn-sm mt-1">Tambah <i class="fa-solid fa-plus"></i></button>
                            </a>
                        </ol>
                    </div>
                </div>
                <hr>
            </div>
        </div>

        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">
                <table class="table table-hover">
                    <thead class="table-secondary">
                        <tr>
                            <th>Brand</th>
                            <th style="width: 2%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($BrandModel as $brand) : ?>
                            <tr>
                                <td><?= $brand['brand']; ?></td>
                                <td>
                                    <a href="/admin/hapus_brand/<?= $brand['id_brand']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('lanjutkan untuk menghapus!!!')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col p-3">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Jenis Mobil</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <a href="/admin/create_jenis_mobil">
                                <button type="button" class="btn btn-primary btn-sm mt-1">Tambah <i class="fa-solid fa-plus"></i></button>
                            </a>
                        </ol>
                    </div>
                </div>
                <hr>
            </div>
        </div>

        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">
                <table class="table table-hover">
                    <thead class="table-secondary">
                        <tr>
                            <th>Jenis Mobil</th>
                            <th style="width: 2%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($JenisMobilModel as $jenis_mobil) : ?>
                            <tr>
                                <td><?= $jenis_mobil['jenis_mobil']; ?></td>
                                <td>
                                    <a href="/admin/hapus_jenis_mobil/<?= $jenis_mobil['id_jenis_mobil']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('lanjutkan untuk menghapus!!!')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<br><br>

<?php if (session()->getFlashdata('pesan') == "Data berhasil dihapus...") : ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Sukses',
            text: '<?= session()->getFlashdata('pesan'); ?>',
            timer: 3000,
            showConfirmButton: false
        })
    </script>
<?php elseif (session()->getFlashdata('pesan') == "Data admin tidak boleh dihapus...") : ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '<?= session()->getFlashdata('pesan'); ?>',
            timer: 3000,
            showConfirmButton: false
        })
    </script>
<?php endif; ?>

<?= $this->endSection(''); ?>
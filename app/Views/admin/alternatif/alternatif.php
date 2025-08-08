<?= $this->extend('layout/template_admin'); ?>

<?= $this->section('content_admin'); ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Data Mobil</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <a href="/admin/create_alternatif">
                        <button type="button" class="btn btn-primary btn-sm mt-1">Tambah <i class="fa-solid fa-plus"></i></button>
                    </a>
                </ol>
                <ol class="breadcrumb float-sm-right me-3">
                    <form action="/admin/caridialternatif" method="POST" enctype="multipart/form-data" class="d-flex mt-1" role="search">
                        <?= csrf_field(); ?>
                        <input type="text" class="form-control form-control-sm" name="carialt" value="<?= $carialt; ?>">
                        <button type="submit" class="btn btn-primary btn-sm rounded-0"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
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
                    <th class="datadi_hp">Kode</th>
                    <th>Mobil</th>
                    <th class="datadi_hp">Mesin</th>
                    <th class="datadi_hp">Warna</th>
                    <th class="datadi_hp">Jenis Mobil</th>
                    <th class="datadi_hp">Brand</th>
                    <th class="datadi_hp">Harga</th>
                    <th class="datadi_hp">Gambar</th>
                    <th scope="col" colspan="2" style="width: 2%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($AlternatifModel as $alternatif) : ?>
                    <tr>
                        <td class="datadi_hp"><?= $alternatif['kode_alternatif']; ?></td>
                        <td><?= $alternatif['nama_alternatif']; ?></td>
                        <td class="datadi_hp"><?= $alternatif['performa']; ?></td>
                        <td class="datadi_hp"><?= $alternatif['aksel']; ?></td>
                        <td class="datadi_hp"><?= $alternatif['handling']; ?></td>
                        <td class="datadi_hp"><?= $alternatif['efisiensi']; ?></td>
                        <td class="datadi_hp">Rp<?= number_format($alternatif['harga'], 0, ",", "."); ?></td>
                        <td style="width: 150px;" class="datadi_hp">
                            <img class="gambar_produk" src="/image/produk/<?= $alternatif['gambar']; ?>" alt="<?= $alternatif['nama_alternatif']; ?>">
                        </td>
                        <td>
                            <a href="/admin/edit_alternatif/<?= $alternatif['id_alternatif']; ?>" class="btn btn-success btn-sm">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                        </td>
                        <td>
                            <a href="/admin/hapus_alternatif/<?= $alternatif['id_alternatif']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('lanjutkan untuk menghapus!!!')">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (session()->getFlashdata('pesan')) : ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Sukses',
            text: '<?= session()->getFlashdata('pesan'); ?>',
            timer: 3000,
            showConfirmButton: false
        })
    </script>
<?php endif; ?>

<?= $this->endSection(''); ?>
<?= $this->extend('layout/template_admin'); ?>

<?= $this->section('content_admin'); ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Akun</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <a href="/admin/create_akun">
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
                    <th>Username</th>
                    <th>Password</th>
                    <th scope="col" colspan="2" style="width: 2%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($AdminModel as $admin) : ?>
                    <tr>
                        <td><?= $admin['username']; ?></td>
                        <td><?= $admin['password']; ?></td>
                        <?php if ($admin['username'] != "admin"): ?>
                            <td>
                                <a href="/admin/hapus_akun/<?= $admin['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('lanjutkan untuk menghapus!!!')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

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
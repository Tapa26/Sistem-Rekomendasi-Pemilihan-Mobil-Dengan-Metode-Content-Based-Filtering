<?= $this->extend('layout/template_admin'); ?>

<?= $this->section('content_admin'); ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Tambah Data</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                </ol>
            </div>
        </div>
        <hr>
    </div>
</div>

<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        <form action="/admin/save_akun" method="POST" enctype="multipart/form-data">
            <?= csrf_field(); ?>

            <div class="row mb-3">
                <label for="username" class="col-sm-2 col-form-label"><b>Username</b></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
            </div>

            <div class="row mb-3">
                <label for="password" class="col-sm-2 col-form-label"><b>Passowrd</b></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="password" name="password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 80px;">Tambah</button>
            <a href="/admin/akun" class="btn btn-danger" style="width: 80px;">Batal</a>
        </form>
    </div>
</div>

<?= $this->endSection(''); ?>
<?= $this->extend('layout/template_admin'); ?>

<?= $this->section('content_admin'); ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Ubah Data</h1>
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
        <form action="/admin/update_alternatif/<?= $alternatif['id_alternatif']; ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field(); ?>

            <input type="hidden" name="id_alternatif" value="<?= $alternatif['id_alternatif']; ?>">
            <input type="hidden" name="gambar_lama" value="<?= $alternatif['gambar']; ?>">

            <div class="row mb-3">
                <label for="kode_alternatif" class="col-sm-2 col-form-label"><b>Kode</b></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="kode_alternatif" name="kode_alternatif" value="<?= $alternatif['kode_alternatif']; ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label for="nama_alternatif" class="col-sm-2 col-form-label"><b>Mobil</b></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control text-capitalize" id="nama_alternatif" name="nama_alternatif" value="<?= $alternatif['nama_alternatif']; ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <label for="performa" class="col-sm-2 col-form-label"><b>Mesin</b></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control text-capitalize" id="performa" name="performa" value="<?= $alternatif['performa']; ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <label for="aksel" class="col-sm-2 col-form-label"><b>Warna</b></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control text-capitalize" id="aksel" name="aksel" value="<?= $alternatif['aksel']; ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <label for="handling" class="col-sm-2 col-form-label"><b>Jenis Mobil</b></label>
                <div class="col-sm-10">
                    <select class="form-select" aria-label="Default select example" name="handling">
                        <option value="<?= $alternatif['handling']; ?>" selected><?= $alternatif['handling']; ?></option>
                        <?php foreach ($JenisMobilModel as $jenis_mobil) : ?>
                            <option value="<?= $jenis_mobil["jenis_mobil"]; ?>"><?= $jenis_mobil["jenis_mobil"]; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <label for="efisiensi" class="col-sm-2 col-form-label"><b>Brand</b></label>
                <div class="col-sm-10">
                    <select class="form-select" aria-label="Default select example" name="efisiensi">
                        <option value="<?= $alternatif['efisiensi']; ?>" selected><?= $alternatif['efisiensi']; ?></option>
                        <?php foreach ($BrandModel as $brand) : ?>
                            <option value="<?= $brand["brand"]; ?>"><?= $brand["brand"]; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <?php $hargatampil = number_format($alternatif['harga'], 0, ",", "."); ?>

            <div class="row mb-3">
                <label for="harga" class="col-sm-2 col-form-label"><b>Harga</b></label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="harga" name="harga" value="<?= $hargatampil; ?>" required min="1" step="1" onkeydown="return numbersonly(this, event);" onkeyup="javascript:tandaPemisahTitik(this);">
                </div>
            </div>

            <div class="row mb-3">
                <label for="pajak" class="col-sm-2 col-form-label"><b>Jumlah Seat</b></label>
                <div class="col-sm-10">
                    <input type="number" class="form-control" id="pajak" name="pajak" value="<?= $alternatif['pajak']; ?>" required min="1" max="10" step="1">
                </div>
            </div>

            <div class="row mb-3">
                <label for="gambar" class="col-sm-2 col-form-label"><b>Gambar<span class="text-danger">*</span></b></label>
                <div class="col-sm-5 mb-3">
                    <input class="form-control <?= ($validation->hasError('gambar')) ? 'is-invalid' : ''; ?>" type="file" id="gambar" name="gambar">
                    <div class=" invalid-feedback">
                        <?= $validation->getError('gambar'); ?>
                    </div>
                </div>

                <div class="col-sm-5 text-center">
                    <img src="/image/produk/<?= $alternatif['gambar']; ?>" width="100">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 80px;">Ubah</button>
            <a href="/admin/alternatif" class="btn btn-danger" style="width: 80px;">Batal</a>
            <br><br>
            <br><br>
        </form>
    </div>
</div>

<script>
    function tandaPemisahTitik(b) {
        var _minus = false;
        if (b < 0) _minus = true;
        b = b.toString();
        b = b.replace(".", "");
        b = b.replace("-", "");
        c = "";
        panjang = b.length;
        j = 0;
        for (i = panjang; i > 0; i--) {
            j = j + 1;
            if (((j % 3) == 1) && (j != 1)) {
                c = b.substr(i - 1, 1) + "." + c;
            } else {
                c = b.substr(i - 1, 1) + c;
            }
        }
        if (_minus) c = "-" + c;
        return c;
    }

    function numbersonly(ini, e) {
        if (e.keyCode >= 49) {
            if (e.keyCode <= 57) {
                a = ini.value.toString().replace(".", "");
                b = a.replace(/[^\d]/g, "");
                b = (b == "0") ? String.fromCharCode(e.keyCode) : b + String.fromCharCode(e.keyCode);
                ini.value = tandaPemisahTitik(b);
                return false;
            } else if (e.keyCode <= 105) {
                if (e.keyCode >= 96) {
                    //e.keycode = e.keycode - 47;
                    a = ini.value.toString().replace(".", "");
                    b = a.replace(/[^\d]/g, "");
                    b = (b == "0") ? String.fromCharCode(e.keyCode - 48) : b + String.fromCharCode(e.keyCode - 48);
                    ini.value = tandaPemisahTitik(b);
                    //alert(e.keycode);
                    return false;
                } else {
                    return false;
                }
            } else {
                return false;
            }
        } else if (e.keyCode == 48) {
            a = ini.value.replace(".", "") + String.fromCharCode(e.keyCode);
            b = a.replace(/[^\d]/g, "");
            if (parseFloat(b) != 0) {
                ini.value = tandaPemisahTitik(b);
                return false;
            } else {
                return false;
            }
        } else if (e.keyCode == 95) {
            a = ini.value.replace(".", "") + String.fromCharCode(e.keyCode - 48);
            b = a.replace(/[^\d]/g, "");
            if (parseFloat(b) != 0) {
                ini.value = tandaPemisahTitik(b);
                return false;
            } else {
                return false;
            }
        } else if (e.keyCode == 8 || e.keycode == 46) {
            a = ini.value.replace(".", "");
            b = a.replace(/[^\d]/g, "");
            b = b.substr(0, b.length - 1);
            if (tandaPemisahTitik(b) != "") {
                ini.value = tandaPemisahTitik(b);
            } else {
                ini.value = "";
            }

            return false;
        } else if (e.keyCode == 9) {
            return true;
        } else if (e.keyCode == 17) {
            return true;
        } else {
            //alert (e.keyCode);
            return false;
        }

    }
</script>

<?= $this->endSection(''); ?>
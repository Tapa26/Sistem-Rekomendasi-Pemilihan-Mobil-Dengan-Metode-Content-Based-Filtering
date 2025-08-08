<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/style.css">

    <title><?= $title; ?></title>
</head>

<body>
    <div class="login_section">
        <div class="form-loginpage">
            <div class="px-5 py-3 text-center">
                <form action="/pages/login_proses" method="POST">
                    <h3 class="fw-bold mb-3 text-light">Welcome Admin</h3>
                    <?php if (session()->getFlashdata('error')) { ?>
                        <div class="alert alert-danger" style="margin-top: -5px;">
                            <?php echo session()->getFlashdata('error') ?>
                        </div>
                    <?php } ?>

                    <div class="mb-3">
                        <label class="fw-bold text-light" for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control" value="<?php echo session()->getFlashdata('username') ?>" />
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold text-light" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" />
                    </div>
                    <hr>
                    <div class="row mb-5">
                        <div>
                            <input class="btn px-5 fw-bold text-light buttonlogin_loginpage btn-primary" type="submit" name="login" value="Login">
                        </div>
                    </div>

                    <!-- <a href="/pages/lupa_password" class="text-dark">Lupa password?</a> -->
                    <!-- <a href="/" class="btn btn-sm btn-warning fw-bold">Home</a> -->
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>
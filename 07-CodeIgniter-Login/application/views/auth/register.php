<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <title>Registration - Test BTN</title>

    <style>
        body {
            background-color: #ffffff;
            background-repeat: no-repeat;
            background-size: cover;
        }
    </style>
    
</head>

<body>
    <div class="card shadow rounded" style="width: 700px; margin: 70px auto; background:#ffffff;">
        <div class="row justify-content-center p-3 my-3">
            <div class="col-lg-10 col-md-10 col-12">
                <h1 class="text-center rounded pt-1 text-info" style="text-shadow: 1px 3px 3px azure; width: 300px; height:40px; margin: 2px auto; font-size: 22px; font-weight: 700 !important;"> <?= ucwords("Daftar Akun Btn") ?></h1>
                <div class="py-3">
                    <form action="<?php echo base_url('register') ?>" method="post">
                        <div class="row mt-3"> 
                            <div class="mb-2 col">
                                <label for="username" class="form-label">Username <i style="color: red;">*</i></label>
                                <input type="username" class="form-control" name="username" id="username" placeholder="username" autocomplete="off" autofocus value="<?= set_value('username') ?>">
                                <?= form_error('username', '<small class="text-danger pl-2">', ' </small>'); ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-2 mt-2 col">
                                <label for="password1" class="form-label">Password <i style="color: red;">*</i></label>
                                <input type="password" class="form-control" name="password1" id="password1" placeholder="password">
                                <?= form_error('password1', '<small class="text-danger pl-2">', ' </small>'); ?>
                            </div>

                            <div class="mb-2 mt-2 col">
                                <label for="password2" class="form-label">Verifikasi Password <i style="color: red;">*</i></label>
                                <input type="password" class="form-control" name="password2" id="password2" placeholder="Verifikasi password">
                                <?= form_error('password2', '<small class="text-danger pl-2">', ' </small>'); ?>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-info mt-2 px-5" style="display: inline !important;">Daftar</button>
                        <a href="<?= base_url('authentication') ?>" class="text-decoration-none mt-3" style="color:black;display: inline !important; float: right">Mempunyai akun? Login</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>

</html>

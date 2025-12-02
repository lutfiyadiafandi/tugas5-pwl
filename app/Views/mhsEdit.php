<html>

<head>
    <title>Edit Data Mahasiswa - MVC Example</title>
    <!-- <link rel="stylesheet" href="/assets/css/bootstrap.min.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm">
                    <div class="card-body">

                        <h3 class="text-center mb-4">Edit Data Mahasiswa</h3>

                        <form method="post" action="/mvc-example/?act=update">
                            <input type="hidden" name="id" value="<?= $rs['id'] ?>">
                            <div class="mb-3">
                                <label class="form-label" for="exampleInputNim">NIM</label>
                                <input type="text" class="form-control" id="exampleInputNim" name="nim" placeholder="Masukkan NIM" value="<?= $rs['nim'] ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="exampleInputNama">Nama</label>
                                <input type="text" class="form-control" id="exampleInputNama" name="nama" placeholder="Masukkan Nama" value="<?= $rs['nama'] ?>" required>
                            </div>

                            <div class="d-flex justify-content-between gap-2">
                                <button type="submit" class="btn btn-primary w-50">Update</button>
                                <a href="?act=tampil-data" class="btn btn-danger w-50">Batal</a>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- <script src="/assets/js/bootstrap.bundle.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</body>

</html>
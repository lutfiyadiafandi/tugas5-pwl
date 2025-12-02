<html>

<head>
	<title>Input Mahasiswa - MVC Example</title>
	<!-- <link rel="stylesheet" href="/assets/css/bootstrap.min.css"> -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">

	<div class="container py-5">
		<div class="row justify-content-center">
			<div class="col-md-6">

				<div class="card shadow-sm">
					<div class="card-body">

						<h3 class="text-center mb-4">Input Data Mahasiswa</h3>

						<form method="post" action="/mvc-example/?act=simpan">
							<div class="mb-3">
								<label class="form-label" for="exampleInputNim">NIM</label>
								<input type="text" class="form-control" id="exampleInputNim" name="nim" placeholder="Masukkan NIM" required>
							</div>

							<div class="mb-3">
								<label class="form-label" for="exampleInputNama">Nama</label>
								<input type="text" class="form-control" id="exampleInputNama" name="nama" placeholder="Masukkan Nama" required>
							</div>

							<button type="submit" class="btn btn-primary w-100">Simpan</button>
						</form>

						<hr>

						<div class="text-center">
							<a href="/mvc-example/?act=tampil-data" class="text-decoration-none">
								Lihat Data Mahasiswa
							</a>
						</div>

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
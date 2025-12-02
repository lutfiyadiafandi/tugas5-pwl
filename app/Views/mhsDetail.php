<html>

<head>
	<title>Detail Mahasiswa - MVC Example</title>
	<!-- <link rel="stylesheet" href="/mvc-example/assets/css/bootstrap.css" /> -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">

	<div class="container py-5">
		<div class="row justify-content-center">
			<div class="col-md-5">

				<div class="card shadow-sm">
					<div class="card-body">

						<h3 class="text-center mb-4">Detail Mahasiswa</h3>

						<p><strong>ID:</strong> <?= $rs['id'] ?></p>
						<p><strong>NIM:</strong> <?= $rs['nim'] ?></p>
						<p><strong>Nama:</strong> <?= $rs['nama'] ?></p>

						<div class="mt-4 text-center">
							<a href="/mvc-example/?act=tampil-data" class="btn btn-primary">
								Kembali
							</a>
						</div>

					</div>
				</div>

			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>
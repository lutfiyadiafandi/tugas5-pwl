<html>

<head>
	<title>Data Mahasiswa - MVC Example</title>
	<!-- <link rel="stylesheet" href="/mvc-example/assets/css/bootstrap.css" /> -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">

	<div class="container py-5">
		<h3 class="text-center mb-4">Data Mahasiswa</h3>

		<div class="card shadow-sm">
			<div class="card-body">

				<table class="table table-striped table-bordered table-hover align-middle">
					<thead class="table-dark">
						<tr>
							<th>ID</th>
							<th>NIM</th>
							<th>Nama</th>
							<th width="200">Aksi</th>
						</tr>
					</thead>
					<tbody>

						<?php foreach ($rs as $mhs => $list): ?>
							<tr>
								<td><?= $list['id'] ?></td>
								<td><?= $list['nim'] ?></td>
								<td><?= $list['nama'] ?></td>
								<td>
									<a href="?act=tampil-data&i=<?= $list['id'] ?>"
										class="btn btn-sm btn-info text-white">
										Detail
									</a>
									<a href="?act=edit&i=<?= $list['id'] ?>" class="btn btn-success btn-sm text-white">
										Edit
									</a>
									<a href="?act=delete&i=<?= $list['id'] ?>"
										class="btn btn-danger btn-sm text-white"
										onclick="return confirm('Yakin ingin menghapus data ini?');">
										Hapus
									</a>
								</td>
							</tr>
						<?php endforeach; ?>

					</tbody>
				</table>

				<div class="text-center mt-3">
					<a href="/mvc-example/" class="btn btn-primary">
						Kembali ke Input
					</a>
				</div>

			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>
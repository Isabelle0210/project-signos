<?php

declare(strict_types=1);

?>
<?php require_once __DIR__ . '/layouts/header.php'; ?>

<main class="container min-vh-100 d-flex align-items-center py-5">
	<div class="row justify-content-center w-100">
		<div class="col-12 col-md-10 col-lg-7 col-xl-6">
			<div class="card shadow-lg border-0 rounded-4 overflow-hidden">
				<div class="card-header bg-primary text-white text-center py-3 border-0">
					<h1 class="h4 mb-0">Descubra seu signo</h1>
				</div>
				<div class="card-body p-4 p-md-5 text-center">
					<p class="text-secondary mb-4">
						Informe sua data de nascimento para descobrir o signo correspondente.
					</p>

					<form action="show_zodiac_sign.php" method="POST" class="d-grid gap-3 text-start">
						<div>
							<label for="data_nascimento" class="form-label">Data de nascimento</label>
							<input
								type="date"
								class="form-control form-control-lg"
								id="data_nascimento"
								name="data_nascimento"
								required
							>
							<div class="form-text">O campo e obrigatório.</div>
						</div>

						<button type="submit" class="btn btn-primary btn-lg">Ver meu signo</button>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>
</body>
</html>

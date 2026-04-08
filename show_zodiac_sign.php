<?php

declare(strict_types=1);

function converterDiaMesParaInteiro(string $diaMes): ?int
{
    $partes = explode('/', trim($diaMes));

    if (count($partes) !== 2) {
        return null;
    }

    $dia = (int) trim($partes[0]);
    $mes = (int) trim($partes[1]);

    if (!checkdate($mes, $dia, 2000)) {
        return null;
    }

    return (int) sprintf('%02d%02d', $mes, $dia);
}

function converterDataNascimentoParaInteiro(string $dataNascimento): ?int
{
    $data = DateTimeImmutable::createFromFormat('Y-m-d', $dataNascimento)
        ?: DateTimeImmutable::createFromFormat('d/m/Y', $dataNascimento);

    if (!$data) {
        return null;
    }

    return (int) $data->format('md');
}

$mensagemErro = '';
$signoEncontrado = null;
$dataRecebida = '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $mensagemErro = 'Requisicao invalida. Envie a data pelo formulario.';
} else {
    $dataRecebida = trim((string) ($_POST['data_nascimento'] ?? ''));

    if ($dataRecebida === '') {
        $mensagemErro = 'Digite sua data de nascimento antes de enviar.';
    } else {
        $diaMesUsuario = converterDataNascimentoParaInteiro($dataRecebida);

        if ($diaMesUsuario === null) {
            $mensagemErro = 'Formato de data invalido.';
        } else {
            $xml = simplexml_load_file(__DIR__ . '/signos.xml');

            if ($xml === false) {
                $mensagemErro = 'Nao foi possivel carregar o arquivo signos.xml.';
            } else {
                foreach ($xml->signo as $signo) {
                    $inicio = converterDiaMesParaInteiro((string) $signo->dataInicio);
                    $fim = converterDiaMesParaInteiro((string) $signo->dataFim);

                    if ($inicio === null || $fim === null) {
                        continue;
                    }

                    if ($inicio <= $fim) {
                        $corresponde = $diaMesUsuario >= $inicio && $diaMesUsuario <= $fim;
                    } else {
                        $corresponde = $diaMesUsuario >= $inicio || $diaMesUsuario <= $fim;
                    }

                    if ($corresponde) {
                        $signoEncontrado = [
                            'signoNome' => (string) $signo->signoNome,
                            'descricao' => (string) $signo->descricao,
                        ];
                        break;
                    }
                }

                if ($signoEncontrado === null && $mensagemErro === '') {
                    $mensagemErro = 'Nao foi possivel identificar o signo para a data informada.';
                }
            }
        }
    }
}

require_once __DIR__ . '/layouts/header.php';
?>
<main class="container min-vh-100 d-flex align-items-center py-5">
    <div class="row justify-content-center w-100">
        <div class="col-12 col-md-10 col-lg-7 col-xl-6">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-primary text-white text-center py-3 border-0">
                    <h1 class="h4 mb-0">Resultado do Signo</h1>
                </div>
                <div class="card-body p-4 p-md-5 text-center">
                    <?php if ($mensagemErro !== ''): ?>
                        <div class="alert alert-danger text-start mb-4" role="alert">
                            <?= htmlspecialchars($mensagemErro, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php else: ?>
                        <p class="text-uppercase text-primary fw-semibold mb-2">Seu signo</p>
                        <h2 class="display-6 fw-bold mb-3"><?= htmlspecialchars($signoEncontrado['signoNome'], ENT_QUOTES, 'UTF-8') ?></h2>

                        <div class="card border-0 bg-light rounded-4 text-start">
                            <div class="card-body p-4">
                                <h3 class="h5 card-title mb-3">Descricao</h3>
                                <p class="card-text mb-0">
                                    <?= htmlspecialchars($signoEncontrado['descricao'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="d-grid d-sm-flex justify-content-sm-center gap-2 mt-4">
                        <a href="index.php" class="btn btn-outline-primary px-4">Voltar ao inicio</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>

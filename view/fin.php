<?php
use Utils\Controllers\Partida;

$ganada = !empty($_SESSION['ganada']);
$jugadas = Partida::get_jugadas();
$ultima = $jugadas ? end($jugadas) : ['posiciones' => 0];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mastermind - <?= $ganada ? "Victoria" : "Fin de partida" ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-base-200 min-h-screen">

<main class="max-w-6xl mx-auto p-6">

    <h1 class="text-4xl font-bold text-center mb-8">
        Mastermind
    </h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

        <!-- RESULTADO DE LA PARTIDA -->
        <section class="card bg-base-100 shadow-sm border border-base-300">
            <div class="card-body items-center text-center gap-6">

                <?php if ($ganada): ?>
                    <div class="text-7xl">🏆</div>
                    <h2 class="text-4xl font-bold text-success">¡Has ganado!</h2>
                    <p class="text-base-content/70">Has descubierto la combinación secreta.</p>
                <?php else: ?>
                    <div class="text-7xl">🎯</div>
                    <h2 class="text-4xl font-bold text-error">Fin de partida</h2>
                    <p class="text-base-content/70">Has agotado todos los intentos.</p>
                <?php endif; ?>

                <div class="divider">Clave secreta</div>

                <div class="flex justify-center gap-3 my-4">
                    <?= Partida::fichas_html(\Utils\Controllers\Clave::get_clave()) ?>
                </div>

                <div class="stats bg-base-200 w-full">
                    <div class="stat">
                        <div class="stat-title">Intentos realizados</div>
                        <div class="stat-value"><?= count($jugadas) ?></div>
                    </div>
                    <div class="stat">
                        <div class="stat-title">Aciertos</div>
                        <div class="stat-value"><?= (int)$ultima['posiciones'] ?>/4</div>
                    </div>
                </div>

                <form action="index.php" method="post" class="w-full">
                    <button class="btn btn-primary btn-block" type="submit" name="submit" value="Nueva partida">
                        Volver a jugar
                    </button>
                </form>

            </div>
        </section>

        <!-- HISTÓRICO DE JUGADAS -->
        <section class="card bg-base-100 shadow-sm border border-base-300">
            <div class="card-body">
                <h2 class="card-title text-2xl">Histórico de jugadas</h2>
                <p class="text-sm text-base-content/60">
                    Todas las combinaciones realizadas durante la partida.
                </p>
                <div class="divider my-1"></div>
                <div class="overflow-x-auto">
                    <?= Partida::get_historico_jugadas_html() ?>
                </div>
            </div>
        </section>

    </div>
</main>

</body>
</html>

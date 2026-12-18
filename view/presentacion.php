<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mastermind - Presentación</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-base-200 min-h-screen flex items-center justify-center p-4">

<main class="card bg-base-100 shadow-xl max-w-2xl w-full">

    <div class="card-body gap-6">

        <header class="text-center">

            <div class="flex justify-center gap-3 mb-4">
                <span class="ficha rojo"></span>
                <span class="ficha azul"></span>
                <span class="ficha verde"></span>
                <span class="ficha amarillo"></span>
            </div>

            <h1 class="text-4xl font-bold tracking-widest">
                MASTERMIND
            </h1>

            <p class="text-base-content/60 mt-2">
                ¿Serás capaz de descubrir la combinación secreta?
            </p>

        </header>

        <div class="divider">Cómo jugar</div>

        <ol class="list-decimal list-inside space-y-3">
            <li>Descubre una combinación secreta de 4 colores diferentes.</li>
            <li>La clave se genera aleatoriamente entre 8 colores posibles.</li>
            <li>Dispones de un máximo de 10 intentos.</li>
            <li>Después de cada jugada recibirás información sobre tus aciertos.</li>
        </ol>

        <section class="bg-base-200 rounded-xl p-5 space-y-4">

            <h2 class="text-lg font-semibold">
                Interpretación de los resultados
            </h2>

            <div class="flex items-center gap-3">
                <span class="w-5 h-5 rounded-full bg-black"></span>
                <span>Color correcto en la posición correcta.</span>
            </div>

            <div class="flex items-center gap-3">
                <span class="w-5 h-5 rounded-full bg-white border border-gray-400"></span>
                <span>Color correcto en una posición incorrecta.</span>
            </div>

            <p class="text-sm text-base-content/60">
                No se especificará qué posiciones concretas has acertado.
            </p>

        </section>

        <form action="index.php" method="post">
            <button class="btn btn-primary btn-lg btn-block"
                    name="submit"
                    value="Empezar">
                Empezar a jugar
            </button>
        </form>

    </div>

</main>

</body>
</html>
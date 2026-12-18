<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Mastermind</title>
</head>
<body class="bg-base-200 min-h-screen">

<main class="contenedor">

    <header class="cabecera">
        <h1>Mastermind</h1>
        <p>Descubre la combinación secreta</p>
    </header>
    <div class="tablero">
        <aside class="acciones">
            <div class="opciones">
                <?php require "./view/components/opciones.php"; ?>

            </div>
            <div class="jugar">
                <?php require "./view/components/jugar.php"; ?>

            </div>

        </aside>
        <section class="jugadas">
            <?php require "./view/components/jugadas.php"; ?>

        </section>


    </div>
</main>
<script>
    function cambiarColor(n) {
        let select = document.getElementById("color" + n);
        select.className = "select select-bordered " + select.value
    }
</script>

<?php if (isset($mensaje_js)): ?>
    <script lang="js">
        Swal.fire({
            title: <?=json_encode($titulo_js)?>,
            text: <?=json_encode($mensaje_js)?>,
            icon: <?=json_encode($icono_js ?? "info")?>
        });
    </script>
<?php endif; ?>


</body>
</html>

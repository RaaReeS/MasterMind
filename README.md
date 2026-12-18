# MasterMind (PHP)

Proyecto de clase para la asignatura de **Desarrollo Web en Entorno Servidor (2º DAW)**.  
Consiste en una implementación web del juego **Mastermind** desarrollada en PHP, aplicando separación de lógica y presentación, manejo de sesiones y validación de datos en servidor.

## Descripción

La aplicación genera una clave secreta aleatoria de 4 colores distintos (entre 8 posibles) y el jugador debe adivinarla en un máximo de 10 intentos.

En cada jugada se muestra:
- Número de colores acertados en la **posición correcta**.
- Número de colores correctos pero en **posición incorrecta** (sin indicar cuáles).

El estado de la partida (clave e historial de jugadas) se mantiene mediante sesiones PHP.

## Funcionalidades

- Pantalla de presentación con instrucciones antes de comenzar.
- Generación aleatoria de una clave secreta de 4 colores no repetidos.
- Selección de la combinación mediante formulario (4 selectores).
- Validación en servidor: 4 colores, válidos y sin repetidos.
- Historial numerado de jugadas con resultado de cada intento.
- Resumen de la última jugada.
- Opción para mostrar/ocultar la clave secreta.
- Visualización de porcentajes/contador de uso de colores.
- Reinicio de partida (genera una nueva clave).
- Pantalla final al ganar o al agotar los intentos.
- Control para evitar seguir jugando cuando la partida ha terminado.

## Tecnologías utilizadas

- **PHP** (con tipado estricto en el punto de entrada)
- **Sesiones PHP** (`$_SESSION`) para persistencia de la partida
- **Composer** con autoload **PSR-4**
- **HTML/CSS** (estilos con Tailwind/DaisyUI compilados en `css/style.css`)
- **JavaScript** mínimo (cambio de color en selects y avisos con SweetAlert2)

## Estructura del proyecto

```text
.
├── index.php                  # Punto de entrada
├── route.php                  # Enrutado por acción (submit)
├── composer.json              # Autoload PSR-4
├── class/
│   ├── controllers/
│   │   ├── Clave.php          # Generación y gestión de la clave secreta
│   │   ├── Jugada.php         # Validación y evaluación de una jugada
│   │   └── Partida.php        # Estado de partida, historial y reinicio
│   └── templates/
│       └── Plantilla.php      # Generación del formulario de jugada
├── view/
│   ├── layout.php             # Vista principal del juego
│   ├── presentacion.php       # Pantalla inicial
│   ├── fin.php                # Pantalla final
│   └── components/            # Componentes de la interfaz
└── css/
    └── style.css              # Estilos
```

## Requisitos

- PHP 8.x (recomendado)
- Composer (para regenerar autoload si fuera necesario)
- Servidor web local (Apache/Nginx) o servidor embebido de PHP

## Instalación y ejecución

1. Clona el repositorio:
   ```bash
   git clone https://github.com/RaaReeS/MasterMind.git
   cd MasterMind
   ```

2. (Opcional) Regenera el autoload de Composer:
   ```bash
   composer dump-autoload
   ```

3. Inicia un servidor local con PHP:
   ```bash
   php -S localhost:8000
   ```

4. Abre en el navegador:
   ```
   http://localhost:8000
   ```

## Lógica del juego

- **Colores disponibles:** azul, rojo, naranja, verde, violeta, amarillo, marrón, rosa.
- **Longitud de la clave:** 4 colores.
- **Restricciones:** no se permiten colores repetidos ni valores inválidos.
- **Intentos máximos:** 10 (`Partida::MAX_INTENTOS`).
- **Victoria:** acertar los 4 colores en su posición correcta.
- **Derrota:** agotar los intentos sin acertar la clave.

## Notas

Este proyecto se ha realizado con fines educativos como práctica/examen de clase, priorizando la lógica del juego, la organización del código y la validación en servidor.

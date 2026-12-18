Funcionales
1. Pantalla de presentacion antes de empezar a jugar
2. Generar una clave secreta aleatoria de 4 colores distintos entre 8 (azul, rojo, naranja, verde, violeta, amarillo, marrón, rosa).
3. Guardar la clave durante toda la partida y generar otra al reiniciar.
4. Formulario con 4 selectores de color.
3. Validar en el servidor que hay 4 colores, que son válidos y que no se repiten.
4. Informar de los colores acertados en su posición y de los acertados en otra posición, sin indicar cuales.
5. Mostrar el resultado de la última jugada y el histórico numerado de intentos.
6. Conservar clave y jugadas en sesión entre peticiones.
7. Mostrar/ocultar la clave.
8. Reiniciar la partida reiniciando la clave.
9. Mostrar porcentaje de los botones seleccionados.
10. Finalizar al acertar o al agotar el número máximo de intentos.
11. Pantalla final con el resultado y opción de volver a jugar.

No funcionales/técnicos
- Separar codigo ("class/") de presentación ("view/"), con autoload PSR-4 de Composer.
- Validar toda entrada de "$_POST" (solo se aceptan colores de la lista "Clave::COLORES").
- Evitar que se siga jugando una vez terminada la partida.
- El máximo de intentos debe ser configurable ("Partida::MAX_INTENTOS").
- Iniciar la sesión ("session_start") antes de cualquier salida.
- Un archivo el cual decide que pantalla toca mostrar segun lo que pulsas ("route.php").
- Guardar cada jugada completa ("Jugada::save_jugada()").

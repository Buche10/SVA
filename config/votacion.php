<?php

return [
    // Huella SHA-256 de la clave que permite abrir salas de votación. La clave (32 bytes al azar) no va en el repositorio.
    'clave_hash' => '01d8ee616ffbd07e6bfd2ff04c50eca1027242d41cc7035b87a49a9f08c20735',

    // Segundos para votar en cada pregunta y máximo de personas por sala.
    'segundos' => 25,
    'max_jugadores' => 150,
];

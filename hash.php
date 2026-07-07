<?php

// ── Cambiá esta contraseña por la que quieras hashear ──
$contrasena = "sebas12345";

// Generar el hash con bcrypt (el mismo que usa Laravel)
$hash = password_hash($contrasena, PASSWORD_BCRYPT);

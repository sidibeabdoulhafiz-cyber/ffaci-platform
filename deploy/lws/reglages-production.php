<?php

/*
 * Sets the production values in .env (run from the application folder).
 * Passwords and other existing values are left untouched; nothing is printed.
 */

$fichier = '.env';
$env = file_get_contents($fichier);

$valeurs = [
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'LOG_LEVEL' => 'error',
    'PUBLIC_DISK_IN_PUBLIC' => 'true',
    'SESSION_SECURE_COOKIE' => 'true',
];

foreach ($valeurs as $cle => $valeur) {
    $ligne = $cle.'='.$valeur;
    $env = preg_match('/^'.$cle.'=.*$/m', $env)
        ? preg_replace('/^'.$cle.'=.*$/m', $ligne, $env)
        : rtrim($env)."\n".$ligne."\n";
}

file_put_contents($fichier, $env);
echo "Reglages de production : OK\n";

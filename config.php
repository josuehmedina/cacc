<?php
    function loadEnv($file = 'ini.env') {
        if (!file_exists($file)) {
            throw new Exception("Archivo de configuración no encontrado.");
        }

        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) continue;
            list($key, $value) = explode('=', $line, 2);
            putenv(trim($key) . '=' . trim($value));
        }
    }
?>
<?php

class Conexion
{
    private static $pdo = null;

    // Devuelve siempre la misma conexión (se crea la primera vez)
    public static function getConexion()
    {
        if (self::$pdo == null) {
            // Render da la URL de la BD en la variable de entorno DATABASE_URL
            // Formato: postgresql://usuario:contraseña@host:puerto/basedatos
            $url = parse_url(getenv('DATABASE_URL'));

            $host = $url['host'];
            $puerto = isset($url['port']) ? $url['port'] : 5432;
            $bd = ltrim($url['path'], '/');
            $usuario = urldecode($url['user']);
            $clave = urldecode($url['pass']);

            $dsn = "pgsql:host=$host;port=$puerto;dbname=$bd;sslmode=prefer";

            self::$pdo = new PDO($dsn, $usuario, $clave);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$pdo;
    }
}

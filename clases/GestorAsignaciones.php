<?php

require_once __DIR__ . '/Conexion.php';
require_once __DIR__ . '/Asignacion.php';

class GestorAsignaciones
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::getConexion();
        $this->crearTabla();
    }

    private function crearTabla()
    {
        $this->pdo->exec(
            "CREATE TABLE IF NOT EXISTS asignacion (
                codigo    VARCHAR(20) PRIMARY KEY,
                regalador VARCHAR(50) NOT NULL,
                regalado  VARCHAR(50)
            )"
        );
    }

    public function borrarTodo()
    {
        $this->pdo->exec("TRUNCATE asignacion");
    }

    public function haySorteo()
    {
        $total = $this->pdo->query("SELECT COUNT(*) FROM asignacion")->fetchColumn();
        return $total > 0;
    }

    public function guardar(Asignacion $a)
    {
        $sql = "INSERT INTO asignacion (codigo, regalador, regalado) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$a->getCodigo(), $a->getRegalador(), $a->getRegalado()]);
    }

    public function obtenerTodas()
    {
        $lista = [];
        $filas = $this->pdo->query("SELECT * FROM asignacion ORDER BY regalador");
        foreach ($filas as $f) {
            $lista[] = new Asignacion($f['codigo'], $f['regalador'], $f['regalado']);
        }
        return $lista;
    }

    // Devuelve la asignación del código o null si no existe
    public function buscar($codigo)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM asignacion WHERE codigo = ?");
        $stmt->execute([$codigo]);
        $f = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$f) {
            return null;
        }
        return new Asignacion($f['codigo'], $f['regalador'], $f['regalado']);
    }

    // Devuelve a quién le toca y lo BORRA de la BD en la misma transacción.
    // Si ya se había desvelado (o el código no existe) devuelve null.
    public function desvelar($codigo)
    {
        $this->pdo->beginTransaction();

        $stmt = $this->pdo->prepare(
            "SELECT * FROM asignacion WHERE codigo = ? AND regalado IS NOT NULL FOR UPDATE"
        );
        $stmt->execute([$codigo]);
        $f = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$f) {
            $this->pdo->rollBack();
            return null;
        }

        $stmt = $this->pdo->prepare("UPDATE asignacion SET regalado = NULL WHERE codigo = ?");
        $stmt->execute([$codigo]);

        $this->pdo->commit();

        return new Asignacion($f['codigo'], $f['regalador'], $f['regalado']);
    }
}

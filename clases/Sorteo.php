<?php

require_once __DIR__ . '/Participante.php';
require_once __DIR__ . '/Asignacion.php';

class Sorteo
{
    private $participantes = [];

    public function getParticipantes()
    {
        return $this->participantes;
    }

    public function setParticipantes($participantes)
    {
        $this->participantes = $participantes;
    }

    public function addParticipante(Participante $p)
    {
        $this->participantes[] = $p;
    }

    // Baraja hasta encontrar un reparto válido y devuelve un array de Asignacion
    public function sortear()
    {
        $intentos = 0;

        do {
            $intentos++;
            if ($intentos > 10000) {
                throw new Exception('No hay ningún reparto posible con esas exclusiones');
            }

            $destinos = $this->participantes;
            shuffle($destinos);
        } while (!$this->esValido($destinos));

        $asignaciones = [];
        foreach ($this->participantes as $i => $p) {
            $codigo = bin2hex(random_bytes(6));
            $asignaciones[] = new Asignacion($codigo, $p->getNombre(), $destinos[$i]->getNombre());
        }
        return $asignaciones;
    }

    private function esValido($destinos)
    {
        foreach ($this->participantes as $i => $p) {
            if (!$p->puedeRegalarA($destinos[$i])) {
                return false;
            }
        }
        return true;
    }
}

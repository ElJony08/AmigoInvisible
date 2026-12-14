<?php

class Participante
{
    private $nombre;
    private $prohibido; // nombre de la persona que NO le puede tocar

    public function __construct($nombre, $prohibido = '')
    {
        $this->nombre = $nombre;
        $this->prohibido = $prohibido;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function getProhibido()
    {
        return $this->prohibido;
    }

    public function setProhibido($prohibido)
    {
        $this->prohibido = $prohibido;
    }

    // ¿Le puede tocar esta otra persona?
    public function puedeRegalarA(Participante $otro)
    {
        if ($otro->getNombre() == $this->nombre) {
            return false;
        }
        if ($otro->getNombre() == $this->prohibido) {
            return false;
        }
        return true;
    }
}

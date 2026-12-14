<?php

class Asignacion
{
    private $codigo;
    private $regalador;
    private $regalado; // null cuando ya se ha desvelado

    public function __construct($codigo, $regalador, $regalado)
    {
        $this->codigo = $codigo;
        $this->regalador = $regalador;
        $this->regalado = $regalado;
    }

    public function getCodigo()
    {
        return $this->codigo;
    }

    public function setCodigo($codigo)
    {
        $this->codigo = $codigo;
    }

    public function getRegalador()
    {
        return $this->regalador;
    }

    public function setRegalador($regalador)
    {
        $this->regalador = $regalador;
    }

    public function getRegalado()
    {
        return $this->regalado;
    }

    public function setRegalado($regalado)
    {
        $this->regalado = $regalado;
    }

    public function yaDesvelado()
    {
        return $this->regalado === null;
    }

    // Ruta de la foto: fotos/Nombre.jpg
    public function getFoto()
    {
        return 'fotos/' . rawurlencode($this->regalado) . '.jpg';
    }
}

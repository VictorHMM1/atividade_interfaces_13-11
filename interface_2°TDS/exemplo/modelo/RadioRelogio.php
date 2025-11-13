<?php

require_once("IRadio.php");
require_once("IRelogio.php");

class RadioRelogio implements IRadio, IRelogio{

    private bool $ligado;

    public function mostrarHora(){
        
        return date("H:i:s");

    }

    public function getStatus()
    {
        
        return "Utilize os métodos ligar() e desligar()\n";

    }

    public function ligar(){

        echo"Ligado\n";

    }

    public function desligar(){

        echo"Desligado\n";
        
    }


    /**
     * Get the value of ligado
     */
    public function getLigado(): bool
    {
        return $this->ligado;
    }

    /**
     * Set the value of ligado
     */
    public function setLigado(bool $ligado): self
    {
        $this->ligado = $ligado;

        return $this;
    }
}
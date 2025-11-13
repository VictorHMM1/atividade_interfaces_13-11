<?php

require_once("IRadio.php");

class RadioPortatil implements IRadio {

    private bool $ligado;

    public function getStatus()
    {
        
        if($this->ligado){
            return "Ligado";
        }else{
            return "Desligado";
        }

    }

    public function __construct()
    {

        $this->desligar();
        
    }

    public function ligar(){

        $this->ligado = true;

    }

    public function desligar(){

        $this->ligado = false;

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
<?php

require_once("IFormaGeometrica.php");

class Circulo implements IFormaGeometrica {

    private float $raio;

    public function getArea(){

        $area = $this->raio * 3.14;

        return $area;

    }

    public function getDesenho(){

        echo "o";

    }

    /**
     * Get the value of raio
     */
    public function getRaio(): float
    {
        return $this->raio;
    }

    /**
     * Set the value of raio
     */
    public function setRaio(float $raio): self
    {
        $this->raio = $raio;

        return $this;
    }
}
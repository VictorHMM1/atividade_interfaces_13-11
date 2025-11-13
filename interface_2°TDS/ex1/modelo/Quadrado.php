<?php

require_once("IFormaGeometrica.php");

class Quadrado implements IFormaGeometrica {
    
    private int $lados = 4;

    public function getArea(){

        

    }

    public function getDesenho(){

        return "┌─────────────┐
│             │
│             │
│             │
│             │
│             │
│             │
└─────────────┘";

    }

    /**
     * Get the value of lados
     */
    public function getLados(): int
    {
        return $this->lados;
    }

    /**
     * Set the value of lados
     */
    public function setLados(int $lados): self
    {
        $this->lados = $lados;

        return $this;
    }
}
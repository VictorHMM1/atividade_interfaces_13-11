<?php

require_once("IFormaGeometrica.php");

class Retangulo implements IFormaGeometrica {

    private float $base;
    private float $altura;

    public function getArea(){

    }

    public function getDesenho(){

        echo"┌──────────────────────┐
│                      │
│                      │
│                      │
│                      │
│                      │
│                      │
└──────────────────────┘";

    }

    /**
     * Get the value of base
     */
    public function getBase(): float
    {
        return $this->base;
    }

    /**
     * Set the value of base
     */
    public function setBase(float $base): self
    {
        $this->base = $base;

        return $this;
    }

    /**
     * Get the value of altura
     */
    public function getAltura(): float
    {
        return $this->altura;
    }

    /**
     * Set the value of altura
     */
    public function setAltura(float $altura): self
    {
        $this->altura = $altura;

        return $this;
    }
}
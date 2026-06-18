<?php

use App\IMC;
use PHPUnit\Framework\TestCase;

class IMCTest extends TestCase
{
    public function testImc()
    {

        $peso = 81;
        $altura = 1.80;

        $imc = $this->calcular($altura,$peso);

        $this->assertNotEmpty($imc);
    }

    public function calcular(float $altura,float $peso): float
    {
        if ($altura <= 0) {
            throw new \Exception("La altura debe ser mayor que cero.");
        }

        return $peso / ($altura * $altura);
    }


}
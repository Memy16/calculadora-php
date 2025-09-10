<?php
// Clase para calcular áreas 

class CalculadoraAreas {
    /**
     * Área de un cuadrado
     * @param float $lado Longitud del lado
     * @return float Área del cuadrado
     */
    public function areaCuadrado($lado) {
        return $lado * $lado;
    }
    
    /**
     * Área de un rectángulo
     * @param float $base Base
     * @param float $altura Altura
     * @return float
     */

    public function areaRectangulo($base, $altura) {
        return $base * $altura;
    }
    
    /**
     * Área de una circunferencia
     * @param float $radio Radio 
     * @return float Área
     */

    public function areaCircunferencia($radio) {
        return pi() * $radio * $radio;
    }
    
    /**
     * Área de un triángulo
     * @param float $base Base 
     * @param float $altura Altura 
     * @return float Área 
     */
    
    public function areaTriangulo($base, $altura) {
        return ($base * $altura) / 2;
    }
}
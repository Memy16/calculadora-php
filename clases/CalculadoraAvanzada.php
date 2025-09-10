<?php
// Clase para realizar cálculos avanzados
class CalculadoraAvanzada {
    /**
     * Calcula las raíces de una ecuación cuadrática (fórmula de Bhaskara)
     * @param float $a Coeficiente de x²
     * @param float $b Coeficiente de x
     * @param float $c Término independiente
     * @return array|string Raíces de la ecuación o mensaje de error
     */

    public function ecuacionCuadratica($a, $b, $c) {
        // Verificar si es una ecuación cuadrática
        if ($a == 0) {
            return "Error: No es una ecuación cuadrática (a = 0)";
        }
        
        // Calcular el discriminante
        // discriminante = b^2 - 4ac
        $discriminante = ($b * $b) - (4 * $a * $c);
        
        // Verificar el tipo de soluciones
        if ($discriminante < 0) {
            return "La ecuación no tiene soluciones reales";
        } elseif ($discriminante == 0) {
            // Una solución real
            $x = -$b / (2 * $a);
            return ["x" => $x];
        } else {
            // Dos soluciones reales
            $x1 = (-$b + sqrt($discriminante)) / (2 * $a);
            $x2 = (-$b - sqrt($discriminante)) / (2 * $a);
            return ["x1" => $x1, "x2" => $x2];
        }
    }
    
    /**
     * Calcula la raíz cuadrada
     * @param float $numero Número para calcular la raíz
     * @return float|string Raíz cuadrada o mensaje de error
     */
    
    public function raizCuadrada($numero) {
        if ($numero < 0) {
            return "Error: No se puede calcular la raíz cuadrada de un número negativo";
        }
        return sqrt($numero);
    }
    
    /**
     * Calcula la potencia de un número
     * @param float $base Base
     * @param float $exponente Exponente
     * @return float Resultado de la potencia
     */
    public function potencia($base, $exponente) {
        return pow($base, $exponente);
    }
}
<?php
// Clase para realizar operaciones básicas de calculadora
class Calculadora {
    /**
     * Suma de dos números
     * @param float 
     * @param float
     * @return float 
     */

    public function sumar($num1, $num2) {
        return $num1 + $num2;
    }
    
    /**
     * Resta de dos números
     * @param float 
     * @param float 
     * @return float 
     */

    public function restar($num1, $num2) {
        return $num1 - $num2;
    }
    
    /**
     * Multiplicación de dos números
     * @param float 
     * @param float 
     * @return float 
     */

    public function multiplicar($num1, $num2) {
        return $num1 * $num2;
    }
    
    /**
     * División de dos números
     * @param float 
     * @param float 
     * @return float|string 
     */
    
    public function dividir($num1, $num2) {
        if ($num2 == 0) {
            return "Error: No se puede dividir por cero";
        }
        return $num1 / $num2;
    }
}
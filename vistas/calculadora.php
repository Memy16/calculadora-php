<?php
// Clase Calculadora
$calculadora = new Calculadora();

// Variables para almacenar los valores y el resultado
$num1 = '';
$num2 = '';
$operacion = '';
$resultado = '';

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calcular'])) {
    $num1 = isset($_POST['num1']) ? floatval($_POST['num1']) : 0;
    $num2 = isset($_POST['num2']) ? floatval($_POST['num2']) : 0;
    $operacion = isset($_POST['operacion']) ? $_POST['operacion'] : '';
    
    switch ($operacion) {
        case 'suma':
            $resultado = $calculadora->sumar($num1, $num2);
            break;
        case 'resta':
            $resultado = $calculadora->restar($num1, $num2);
            break;
        case 'multiplicacion':
            $resultado = $calculadora->multiplicar($num1, $num2);
            break;
        case 'division':
            $resultado = $calculadora->dividir($num1, $num2);
            break;
    }
}
?>

<div class="section-container">
    <h2>Calculadora Básica</h2>
    <p>Realiza operaciones básicas de suma, resta, multiplicación y división.</p>
    
    <form method="post" action="index.php?seccion=calculadora">
        <div class="form-group">
            <label for="num1">Primer número:</label>
            <input type="number" name="num1" id="num1" step="any" value="<?php echo $num1; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="num2">Segundo número:</label>
            <input type="number" name="num2" id="num2" step="any" value="<?php echo $num2; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Operación:</label>
            <div class="radio-group">
                <label>
                    <input type="radio" name="operacion" value="suma" <?php echo ($operacion === 'suma') ? 'checked' : ''; ?> required>
                    Suma
                </label>
                <label>
                    <input type="radio" name="operacion" value="resta" <?php echo ($operacion === 'resta') ? 'checked' : ''; ?>>
                    Resta
                </label>
                <label>
                    <input type="radio" name="operacion" value="multiplicacion" <?php echo ($operacion === 'multiplicacion') ? 'checked' : ''; ?>>
                    Multiplicación
                </label>
                <label>
                    <input type="radio" name="operacion" value="division" <?php echo ($operacion === 'division') ? 'checked' : ''; ?>>
                    División
                </label>
            </div>
        </div>
        
        <div class="form-group">
            <button type="submit" name="calcular">Calcular</button>
        </div>
        
        <?php if ($resultado !== ''): ?>
        <div class="result">
            <h3>Resultado:</h3>
            <p><?php echo $resultado; ?></p>
        </div>
        <?php endif; ?>
    </form>
</div>
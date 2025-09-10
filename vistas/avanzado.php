<?php
// Instanciar la clase CalculadoraAvanzada
$calculadoraAvanzada = new CalculadoraAvanzada();

// Variables para almacenar los valores y el resultado
$operacion = '';
$a = '';
$b = '';
$c = '';
$numero = '';
$base = '';
$exponente = '';
$resultado = '';

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calcular_avanzado'])) {
    $operacion = isset($_POST['operacion']) ? $_POST['operacion'] : '';
    
    switch ($operacion) {
        case 'ecuacion':
            $a = isset($_POST['a']) ? floatval($_POST['a']) : 0;
            $b = isset($_POST['b']) ? floatval($_POST['b']) : 0;
            $c = isset($_POST['c']) ? floatval($_POST['c']) : 0;
            $resultado = $calculadoraAvanzada->ecuacionCuadratica($a, $b, $c);
            break;
        case 'raiz':
            $numero = isset($_POST['numero']) ? floatval($_POST['numero']) : 0;
            $resultado = $calculadoraAvanzada->raizCuadrada($numero);
            break;
        case 'potencia':
            $base = isset($_POST['base']) ? floatval($_POST['base']) : 0;
            $exponente = isset($_POST['exponente']) ? floatval($_POST['exponente']) : 0;
            $resultado = $calculadoraAvanzada->potencia($base, $exponente);
            break;
    }
}
?>

<div class="section-container">
    <h2>Cálculos Avanzados</h2>
    <p>Realiza cálculos matemáticos avanzados como ecuaciones cuadráticas, raíces cuadradas y potencias.</p>
    
    <form method="post" action="index.php?seccion=avanzado">
        <div class="form-group">
            <label for="operacion">Selecciona una operación:</label>
            <select name="operacion" id="operacion" required onchange="mostrarCamposAvanzados()">
                <option value="" <?php echo ($operacion === '') ? 'selected' : ''; ?>>Seleccionar...</option>
                <option value="ecuacion" <?php echo ($operacion === 'ecuacion') ? 'selected' : ''; ?>>Ecuación Cuadrática (Bhaskara)</option>
                <option value="raiz" <?php echo ($operacion === 'raiz') ? 'selected' : ''; ?>>Raíz Cuadrada</option>
                <option value="potencia" <?php echo ($operacion === 'potencia') ? 'selected' : ''; ?>>Potencia</option>
            </select>
        </div>
        
        <div id="campos-ecuacion" style="display: <?php echo ($operacion === 'ecuacion') ? 'block' : 'none'; ?>">
            <p>Para la ecuación: ax² + bx + c = 0</p>
            <div class="form-group">
                <label for="a">Valor de a:</label>
                <input type="number" name="a" id="a" step="any" value="<?php echo $a; ?>">
            </div>
            <div class="form-group">
                <label for="b">Valor de b:</label>
                <input type="number" name="b" id="b" step="any" value="<?php echo $b; ?>">
            </div>
            <div class="form-group">
                <label for="c">Valor de c:</label>
                <input type="number" name="c" id="c" step="any" value="<?php echo $c; ?>">
            </div>
        </div>
        
        <div id="campos-raiz" class="form-group" style="display: <?php echo ($operacion === 'raiz') ? 'block' : 'none'; ?>">
            <label for="numero">Número:</label>
            <input type="number" name="numero" id="numero" step="any" value="<?php echo $numero; ?>">
        </div>
        
        <div id="campos-potencia" style="display: <?php echo ($operacion === 'potencia') ? 'block' : 'none'; ?>">
            <div class="form-group">
                <label for="base">Base:</label>
                <input type="number" name="base" id="base" step="any" value="<?php echo $base; ?>">
            </div>
            <div class="form-group">
                <label for="exponente">Exponente:</label>
                <input type="number" name="exponente" id="exponente" step="any" value="<?php echo $exponente; ?>">
            </div>
        </div>
        
        <div class="form-group">
            <button type="submit" name="calcular_avanzado">Calcular</button>
        </div>
        
        <?php if ($resultado !== ''): ?>
        <div class="result">
            <h3>Resultado:</h3>
            <?php if (is_array($resultado)): ?>
                <?php if (isset($resultado['x'])): ?>
                    <p>La ecuación tiene una solución: x = <?php echo $resultado['x']; ?></p>
                <?php else: ?>
                    <p>La ecuación tiene dos soluciones:</p>
                    <p>x₁ = <?php echo $resultado['x1']; ?></p>
                    <p>x₂ = <?php echo $resultado['x2']; ?></p>
                <?php endif; ?>
            <?php else: ?>
                <p><?php echo $resultado; ?></p>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </form>
</div>

<script src="JS/app.js"></script>
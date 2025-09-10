<?php
// Instanciar la clase CalculadoraAreas
$calculadoraAreas = new CalculadoraAreas();

// Variables para almacenar los valores y el resultado
$figura = '';
$lado = '';
$base = '';
$altura = '';
$radio = '';
$resultado = '';

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calcular_area'])) {
    $figura = isset($_POST['figura']) ? $_POST['figura'] : '';
    
    switch ($figura) {
        case 'cuadrado':
            $lado = isset($_POST['lado']) ? floatval($_POST['lado']) : 0;
            $resultado = $calculadoraAreas->areaCuadrado($lado);
            break;
        case 'rectangulo':
            $base = isset($_POST['base']) ? floatval($_POST['base']) : 0;
            $altura = isset($_POST['altura']) ? floatval($_POST['altura']) : 0;
            $resultado = $calculadoraAreas->areaRectangulo($base, $altura);
            break;
        case 'circunferencia':
            $radio = isset($_POST['radio']) ? floatval($_POST['radio']) : 0;
            $resultado = $calculadoraAreas->areaCircunferencia($radio);
            break;
        case 'triangulo':
            $base = isset($_POST['base']) ? floatval($_POST['base']) : 0;
            $altura = isset($_POST['altura']) ? floatval($_POST['altura']) : 0;
            $resultado = $calculadoraAreas->areaTriangulo($base, $altura);
            break;
    }
}
?>

<div class="section-container">
    <h2>Cálculo de Áreas Geométricas</h2>
    <p>Calcula el área de diferentes figuras geométricas.</p>
    
    <form method="post" action="index.php?seccion=areas">
        <div class="form-group">
            <label for="figura">Selecciona una figura:</label>
            <select name="figura" id="figura" required onchange="mostrarCampos()">
                <option value="" <?php echo ($figura === '') ? 'selected' : ''; ?>>Seleccionar...</option>
                <option value="cuadrado" <?php echo ($figura === 'cuadrado') ? 'selected' : ''; ?>>Cuadrado</option>
                <option value="rectangulo" <?php echo ($figura === 'rectangulo') ? 'selected' : ''; ?>>Rectángulo</option>
                <option value="circunferencia" <?php echo ($figura === 'circunferencia') ? 'selected' : ''; ?>>Circunferencia</option>
                <option value="triangulo" <?php echo ($figura === 'triangulo') ? 'selected' : ''; ?>>Triángulo</option>
            </select>
        </div>
        
        <div id="campo-lado" class="form-group" style="display: <?php echo ($figura === 'cuadrado') ? 'block' : 'none'; ?>">
            <label for="lado">Lado (cm):</label>
            <input type="number" name="lado" id="lado" step="any" value="<?php echo $lado; ?>">
        </div>
        
        <div id="campo-base" class="form-group" style="display: <?php echo ($figura === 'rectangulo' || $figura === 'triangulo') ? 'block' : 'none'; ?>">
            <label for="base">Base (cm):</label>
            <input type="number" name="base" id="base" step="any" value="<?php echo $base; ?>">
        </div>
        
        <div id="campo-altura" class="form-group" style="display: <?php echo ($figura === 'rectangulo' || $figura === 'triangulo') ? 'block' : 'none'; ?>">
            <label for="altura">Altura (cm):</label>
            <input type="number" name="altura" id="altura" step="any" value="<?php echo $altura; ?>">
        </div>
        
        <div id="campo-radio" class="form-group" style="display: <?php echo ($figura === 'circunferencia') ? 'block' : 'none'; ?>">
            <label for="radio">Radio (cm):</label>
            <input type="number" name="radio" id="radio" step="any" value="<?php echo $radio; ?>">
        </div>
        
        <div class="form-group">
            <button type="submit" name="calcular_area">Calcular Área</button>
        </div>
        
        <?php if ($resultado !== ''): ?>
        <div class="result">
            <h3>Resultado:</h3>
            <p>El área es: <?php echo $resultado; ?> cm²</p>
        </div>
        <?php endif; ?>
    </form>
</div>

<script src="JS/app.js"></script>

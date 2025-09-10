<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Web</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <h1>Calculadora Web</h1>
        
        <nav>
            <ul>
                <li><a href="index.php?seccion=calculadora">Calculadora Básica</a></li>
                <li><a href="index.php?seccion=areas">Áreas Geométricas</a></li>
                <li><a href="index.php?seccion=avanzado">Cálculos Avanzados</a></li>
            </ul>
        </nav>
        
        <div class="content">
            <?php
            // Incluir las clases
            require_once 'clases/Calculadora.php';
            require_once 'clases/CalculadoraAreas.php';
            require_once 'clases/CalculadoraAvanzada.php';
            
            // Determinar qué sección mostrar
            $seccion = isset($_GET['seccion']) ? $_GET['seccion'] : 'calculadora';
            
            switch ($seccion) {
                case 'calculadora':
                    include 'vistas/calculadora.php';
                    break;
                case 'areas':
                    include 'vistas/areas.php';
                    break;
                case 'avanzado':
                    include 'vistas/avanzado.php';
                    break;
                default:
                    include 'vistas/calculadora.php';
                    break;
            }
            ?>
        </div>
    </div>
</body>
</html>
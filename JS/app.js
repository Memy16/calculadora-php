function mostrarCampos() {
        const figura = document.getElementById('figura').value;
        
        document.getElementById('campo-lado').style.display = 'none';
        document.getElementById('campo-base').style.display = 'none';
        document.getElementById('campo-altura').style.display = 'none';
        document.getElementById('campo-radio').style.display = 'none';
        
        switch (figura) {
            case 'cuadrado':
                document.getElementById('campo-lado').style.display = 'block';
                break;
            case 'rectangulo':
            case 'triangulo':
                document.getElementById('campo-base').style.display = 'block';
                document.getElementById('campo-altura').style.display = 'block';
                break;
            case 'circunferencia':
                document.getElementById('campo-radio').style.display = 'block';
                break;
        }
    }

    function mostrarCamposAvanzados() {
        const operacion = document.getElementById('operacion').value;
        
        document.getElementById('campos-ecuacion').style.display = 'none';
        document.getElementById('campos-raiz').style.display = 'none';
        document.getElementById('campos-potencia').style.display = 'none';
        
        switch (operacion) {
            case 'ecuacion':
                document.getElementById('campos-ecuacion').style.display = 'block';
                break;
            case 'raiz':
                document.getElementById('campos-raiz').style.display = 'block';
                break;
            case 'potencia':
                document.getElementById('campos-potencia').style.display = 'block';
                break;
        }
    }

    
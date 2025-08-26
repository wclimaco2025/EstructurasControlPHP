<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4 - Bucle Anidado (Pirámide)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            line-height: 1.6;
        }
        h1 {
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .result {
            background-color: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        code {
            background-color: #f0f0f0;
            padding: 2px 5px;
            border-radius: 3px;
            font-family: monospace;
        }
        pre {
            background-color: #f8f8f8;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <h1>Ejercicio 4 - Bucle Anidado (Pirámide)</h1>
    <p>Programa que utiliza bucles anidados para imprimir un patrón de asteriscos en forma de pirámide.</p>
    
    <div class="result">
        <?php
        // Función para imprimir una pirámide de asteriscos
        function imprimirPiramide($altura) {
            // Validar que la altura sea un número positivo
            if ($altura <= 0) {
                return "La altura debe ser un número positivo.";
            }
            
            $resultado = "";
            
            // Bucle externo para cada fila
            for ($fila = 1; $fila <= $altura; $fila++) {
                // Espacios en blanco antes de los asteriscos (para centrar)
                for ($espacio = 1; $espacio <= $altura - $fila; $espacio++) {
                    $resultado .= " ";
                }
                
                // Asteriscos para esta fila
                for ($asterisco = 1; $asterisco <= 2 * $fila - 1; $asterisco++) {
                    $resultado .= "*";
                }
                
                // Nueva línea después de cada fila
                $resultado .= "\n";
            }
            
            return $resultado;
        }
        
        // Altura de la pirámide
        $altura = 5;
        
        ?><h3>Pirámide de asteriscos con altura <?= $altura ?>:</h3>
        <pre><?= imprimirPiramide($altura) ?></pre>
        
        <h3>Pirámides de diferentes alturas:</h3>
        <?php
        for ($i = 3; $i <= 10; $i += 2) {
            ?><h4>Altura <?= $i ?>:</h4>
            <pre><?= imprimirPiramide($i) ?></pre><?php
        }
        
        // Método alternativo usando str_repeat
        function imprimirPiramideAlternativa($altura) {
            if ($altura <= 0) {
                return "La altura debe ser un número positivo.";
            }
            
            $resultado = "";
            
            for ($i = 1; $i <= $altura; $i++) {
                // Usar str_repeat para repetir caracteres
                $espacios = str_repeat(" ", $altura - $i);
                $asteriscos = str_repeat("*", 2 * $i - 1);
                $resultado .= $espacios . $asteriscos . "\n";
            }
            
            return $resultado;
        }
        ?>
        
        <h3>Usando método alternativo (str_repeat):</h3>
        <pre><?= imprimirPiramideAlternativa(5) ?></pre>
    </div>
    
    <p><a href="index.php">Volver al índice</a></p>
</body>
</html>
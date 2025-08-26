<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1 - Lista Invertida</title>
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
    </style>
</head>
<body>
    <h1>Ejercicio 1 - Lista Invertida</h1>
    <p>Programa que toma un array de números y devuelve una nueva lista que contiene los mismos elementos en orden inverso.</p>
    
    <div class="result">
        <?php
        // Función para invertir un array
        function invertirArray($array) {
            $arrayInvertido = [];
            $longitud = count($array);
            
            for ($i = $longitud - 1; $i >= 0; $i--) {
                $arrayInvertido[] = $array[$i];
            }
            
            return $arrayInvertido;
        }
        
        // Array de ejemplo
        $numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
        
        ?><p><strong>Array original:</strong></p>
        <pre><?php
        print_r($numeros);
        ?></pre>
        
        <?php
        // Invertir el array usando la función
        $numerosInvertidos = invertirArray($numeros);
        ?>
        
        <p><strong>Array invertido:</strong></p>
        <pre><?php
        print_r($numerosInvertidos);
        ?></pre>
        
        <p><strong>Array invertido usando array_reverse():</strong></p>
        <pre><?php
        print_r(array_reverse($numeros));
        ?></pre>
        <?php
        ?>
    </div>
    <p><a href="index.php">Volver al índice</a></p>
</body>
</html>
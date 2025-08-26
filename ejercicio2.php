<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2 - Suma de Números Pares</title>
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
    <h1>Ejercicio 2 - Suma de Números Pares</h1>
    <p>Script que suma todos los números pares en un array de números enteros.</p>
    
    <div class="result">
        <?php
        // Función para sumar números pares en un array
        function sumarPares($array) {
            $suma = 0;
            
            foreach ($array as $numero) {
                // Verificar si el número es par (divisible por 2)
                if ($numero % 2 == 0) {
                    $suma += $numero;
                }
            }
            
            return $suma;
        }
        
        // Array de ejemplo
        $numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
        
        ?>
        <p><strong>Array de números:</strong></p>
        <pre>
            <?php
               print_r($numeros);
            ?>
        </pre><?php
        
        // Calcular la suma de los números pares
        $sumaPares = sumarPares($numeros);
        
        $numerosPares = [];
        foreach ($numeros as $numero) {
            if ($numero % 2 == 0) {
                $numerosPares[] = $numero;
            }
        }
        ?>
        <p><strong>Números pares en el array:</strong> 
        
        <?= implode(", ", $numerosPares) ?>
        </p>
        
        <p><strong>Suma de los números pares:</strong> <?= $sumaPares ?></p>
    </div>


    
    <p><a href="index.php">Volver al índice</a></p>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3 - Frecuencia de Caracteres</title>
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
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <h1>Ejercicio 3 - Frecuencia de Caracteres</h1>
    <p>Función que toma una cadena de texto y devuelve un array asociativo que muestra la frecuencia de cada carácter en la cadena.</p>
    
    <div class="result">
        <?php
        // Función para contar la frecuencia de caracteres en una cadena
        function contarFrecuenciaCaracteres($cadena) {
            $frecuencia = [];
            
            // Convertir a minúsculas para no distinguir entre mayúsculas y minúsculas
            // Comentar esta línea si se desea distinguir entre mayúsculas y minúsculas
            // $cadena = strtolower($cadena);
            
            // Recorrer cada carácter de la cadena
            for ($i = 0; $i < strlen($cadena); $i++) {
                $caracter = $cadena[$i];
                
                // Si el carácter ya existe en el array, incrementar su contador
                if (isset($frecuencia[$caracter])) {
                    $frecuencia[$caracter]++;
                } else {
                    // Si es la primera vez que aparece, inicializar su contador en 1
                    $frecuencia[$caracter] = 1;
                }
            }
            
            return $frecuencia;
        }
        
        // Cadena de ejemplo
        $texto = "Hola Mundo! Este es un ejemplo de conteo de frecuencia de caracteres.";
        
        ?><p><strong>Texto de ejemplo:</strong> <?= $texto ?></p><?php
        
        // Calcular la frecuencia de caracteres
        $frecuencia = contarFrecuenciaCaracteres($texto);
        
        // Mostrar los resultados en una tabla
        ?><h3>Frecuencia de caracteres:</h3>
        <table>
            <tr><th>Carácter</th><th>Frecuencia</th></tr>
        <?php
        // Ordenar por carácter
        ksort($frecuencia);
        
        foreach ($frecuencia as $caracter => $cantidad) {
            // Mostrar el espacio de forma visible
            $caracterMostrado = ($caracter === ' ') ? '(espacio)' : htmlspecialchars($caracter);
            ?><tr><td><?= $caracterMostrado ?></td><td><?= $cantidad ?></td></tr><?php
        }
        ?>
        </table>
        
        <h3>Usando la función count_chars() de PHP:</h3>
        <table>
            <tr><th>Carácter</th><th>Código ASCII</th><th>Frecuencia</th></tr>
        <?php
        // Método alternativo usando la función count_chars() de PHP
        $frecuencia2 = count_chars($texto, 1);
        
        // Ordenar por código ASCII (ya viene ordenado por defecto)
        foreach ($frecuencia2 as $ascii => $cantidad) {
            $caracter = chr($ascii);
            $caracterMostrado = ($caracter === ' ') ? '(espacio)' : htmlspecialchars($caracter);
            ?><tr><td><?= $caracterMostrado ?></td><td><?= $ascii ?></td><td><?= $cantidad ?></td></tr><?php
        }
        ?>
        </table>
    </div>
    
    <p><a href="index.php">Volver al índice</a></p>
</body>
</html>
<?php
// Nivel 1: Lógica con Funciones

// Problema 1: Calculadora de Descuentos
function calcularDescuento($precioBase, $tipoProducto) 
{
    $descuentos = 
    [
        "electronica" => 0.15,
        "ropa" => 0.10,
        "alimentacion" => 0.05
    ];
    
    if (!array_key_exists($tipoProducto, $descuentos)) 
    {
        return "Error: La categoría '$tipoProducto' no existe";
    }
    
    $descuento = $descuentos[$tipoProducto];
    return $precioBase * (1 - $descuento);
}

// Prueba
echo calcularDescuento(10, "electronica") . "<br>";

// Problema 2: El Juego "FizzBuzz"
function fizzBuzz($num) 
{
    $esDivisiblePor3 = ($num % 3 == 0);
    $esDivisiblePor5 = ($num % 5 == 0);
    
    if ($esDivisiblePor3 && $esDivisiblePor5) 
    {
        return "FizzBuzz";
    } elseif ($esDivisiblePor3) 
    {
        return "Fizz";
    } elseif ($esDivisiblePor5) 
    {
        return "Buzz";
    }
    
    return "$num no cumple los criterios";
}

// Prueba
echo fizzBuzz(5) . "<br>";

// Problema 3: Validador de Contraseña
function validarContraseña($pass) 
{
    $longitud = strlen($pass);
    $tieneNumeros = preg_match('/[0-9]/', $pass);
    $tieneMayusculas = preg_match('/[A-Z]/', $pass);
    $tieneMinusculas = preg_match('/[a-z]/', $pass);
    
    $requisitos = $tieneNumeros + $tieneMayusculas + $tieneMinusculas;
    
    if ($longitud > 8 && $requisitos == 3) 
    {
        return "FUERTE";
    } elseif ($longitud > 8 && $requisitos >= 2) 
    {
        return "MEDIA";
    }
    
    return "DÉBIL";
}

// Prueba
echo validarContraseña( "Contraseña") . "<br>";

// Nivel 2: Manipulación Avanzada de Arrays
// Problema 4: Encontrar el Valor Máximo
function encontrarMaximo($array) 
{
    $maximo = $array[0];
    foreach ($array as $valor) 
    {
        if ($valor > $maximo) 
        {
            $maximo = $valor;
        }
        echo $valor . "<br>";
    };
    return $maximo;
}

// Prueba
echo encontrarMaximo([2,4,6,8,2,3,1,0]) . "<br>";


// Problema 5: Filtrar Usuarios por Criterio
function Usuarios($nombreBuscado = null, $edadBuscada = null, $estadoActivo = null) 
{
    $baseUsuarios = 
    [
        ['nombre' => 'Ana', 'edad' => 25, 'activo' => true],
        ['nombre' => 'Juan', 'edad' => 17, 'activo' => true],
        ['nombre' => 'Pedro', 'edad' => 35, 'activo' => false],
        ['nombre' => 'Sofía', 'edad' => 22, 'activo' => true]
    ];
    
    $resultados = [];
    
    foreach ($baseUsuarios as $usuario) 
        {
        $coincide = true;
        
        if ($nombreBuscado !== null && $usuario['nombre'] !== $nombreBuscado) 
        {
            $coincide = false;
        }
        if ($edadBuscada !== null && $usuario['edad'] !== $edadBuscada) 
        {
            $coincide = false;
        }
        if ($estadoActivo !== null && $usuario['activo'] !== $estadoActivo) 
        {
            $coincide = false;
        }
        
        if ($coincide) 
        {
            $estado = $usuario['activo'] ? "Activo" : "Inactivo";
            $resultados[] = "{$usuario['nombre']} - {$usuario['edad']} años - $estado";
        }
    }
    
    return empty($resultados) ? "No hay usuarios" : implode("<br>", $resultados);
}

// Prueba
echo Usuarios(null, null, true);
?>
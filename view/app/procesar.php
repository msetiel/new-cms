<!DOCTYPE html>
<html lang="gl" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="a site description">
    <meta name="keywords" content="keys, to, seo">
    <meta name="author" content="setiel">
    <title>Convocatoria para desenvolvedor web</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>


<?php

function limparDatos($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}




//array para erros 
$erros = [];

//validar cada campo
if ($_SERVER["REQUEST_METHOD"] == "POST") { //SE O SERVIDOR RECIBE O REQUEST POST:
    //nome
    if (empty($_POST["nome"])) {                     //todo o que chega por post gardase na variable post
        $erros["nome"] = "O nome é obrigatorio";
    } else {
        $nome = limparDatos($_POST["nome"]);
        if (strlen($nome) < 2) {
            $erros["nome"] = "O nome debe ter polo menos dous caracteres";
        }
    }

    //apelidos
    if (empty($_POST["apelidos"])) {
        $erros["apelidos"] = "Os apelidos son obrigatorios";
    } else {
        $apelidos = limparDatos($_POST["apelidos"]);
    }


    //teléfono
    if (empty($_POST["telefono"])) {
        $erros["telefono"] = "O teléfono é obrigatorio";
    } else {
        $telefono = limparDatos($_POST["telefono"]);
        if (!preg_match("/^[0-9]{9}$/", $telefono)) {
            $erros["telefono"] = "O teléfono debe ter 9 díxitos";
        }
    }

    //email
    if (empty($_POST["email"])) {
        $erros["email"] = "O email é obrigatorio";
    } else {
        $email = limparDatos($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros["email"] = "Introduce un email válido";
        }
    }

    //estudos
    if (empty($_POST["estudos"])) {
        $erros["estudos"] = "Selecciona un nivel de estudos";
    } else {
        $estudos = limparDatos($_POST["estudos"]);
    }

    //residencia
    if (empty($_POST["cambio_residencia"])) {
        $erros["cambio_residencia"] = "Selecciona unha opción";
    } else {
        $cambio_residencia = limparDatos($_POST["cambio_residencia"]);
    }

    //habilidades
    if (empty($_POST["skills"])) {
        $erros["skills"] = "Selecciona polo menos unha habilidade";
    } else {
        $skills = $_POST["skills"];
        //validar skill
        foreach ($skills as $skill) { //individualizacion do array
            $skill = limparDatos($skill);
        }
    }

    //resumo biográfico
    if (empty($_POST["resumo"])){
        $erros["resumo"] = "O resumo é obrigatorio";
    } else {
        $resumo = limparDatos($_POST["resumo"]);
        if(strlen($resumo) < 50) {
            $erros["resumo"] = "O resumo debe ter polo menos 50 caracteres";
        }
    }

    //se non hai erros procesanse os datos
    if(empty($erros)){
        //gardar os datos nunha base de datos, enviar un email...

        //mostrar os datos
        echo "<h1>Solicitude recibida correctamente:</h1>";
        echo "<p><strong>Nome:</strong> $nome</p>";
        echo "<p><strong>Apelidos:</strong> $apelidos</p>";
        echo "<p><strong>Teléfono:</strong> $telefono</p>";
        echo "<p><strong>Email:</strong> $email</p>";
        echo "<p><strong>Nivel de estudos:</strong> $estudos</p>";
        echo "<p><strong>Cambio de residencia:</strong> $cambio_residencia</p>";
        echo "<p><strong>Habilidades:</strong>" . implode(", ", $skills) . "</p>";
        echo "<p><strong>Resumo biográfico:</strong>" .  nl2br($resumo)  . "</p>";

        exit();
    } /*else {
        //
    }*/
}
?>

</body>

</html>
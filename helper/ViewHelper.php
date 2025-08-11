<?php
namespace App\Helper;

class ViewHelper{

    function vista($carpeta, $archivo, $datos=null){

        //chamara á cabeceira
        require("../view/$carpeta/partials/header.php");

        //chamar ao contido
        require("../view/$carpeta/$archivo.php");


        //chamar ao footer
        require("../view/$carpeta/partials/footer.php");
    }
}



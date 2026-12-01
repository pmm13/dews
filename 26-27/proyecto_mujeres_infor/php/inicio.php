<?php
/* Inicio de la pagina web
    Autor: Pablo Martínez Masero    
    Licencia: GLP
    Fecha: 04/11/2026
*/
if($_SERVER["REQUEST_METHOD"] === "POST"){
    if(isset($_POST['publicar'])){
        header( 'Location: ../php/publicar_perfil.php');
        exit;
    }
}


require("../html/inicio.html");
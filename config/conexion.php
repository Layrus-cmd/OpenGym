<?php

$conexion = mysqli_connect(
    "localhost",
    "root",
    "",
    "opengym"
);

if(!$conexion){
    die("Error de conexion");
}

?>
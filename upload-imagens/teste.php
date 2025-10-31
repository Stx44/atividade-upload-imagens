<?php

require_once 'classes/produto.class.php';
$p = new Produto();

$con = $p->conecta();
if ($con){
    echo"<script> alert('conectado ao banco de dados') </script>";
}else{
    echo"<script> alert('erro ao conectar no banco de dados') </script>";
}


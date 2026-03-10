<?php
    include_once 'TRAITEMENTS/fonctions.php'
    $id_boisson = $_GET['id_boisson'];

    if($id_boisson){
        deleteBoisson($id_boisson);
    }

   // echo "<h1> . $id_boisson </h1>";







?>
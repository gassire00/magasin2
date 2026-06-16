<?php
$conn = new mysqli("localhost", "root", "", "repertoire");

if($conn->connect_error){
    die("Erreur connexion");
}
?>
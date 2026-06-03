<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$link = mysqli_connect("localhost", "root", "", "prova");

$email = $_POST["email"];
$senha = $_POST["senha"];
$result = mysqli_query($link, "SELECT * FROM usuarios where email='$email' and senha='$senha'");

$row_cnt = mysqli_num_rows($result);

if($row_cnt === 1){
    header("location: ./certo.php");
} else {
    header("location: ./erro.php");
}
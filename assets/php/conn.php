<?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "gaming";

    $conn = mysqli_connect($host, $user, $password, $database);

    if(!$conn){
        echo "Erro ao conectar com o banco de dados" . mysqli_connect_error();

    }

    mysqli_set_charset($conn, "utf8");

    function desformatador($type, $value){
        if($type === "phone"){
            return preg_replace("/\D/", "", $value);
        }

        return $value;
    }
    ?>

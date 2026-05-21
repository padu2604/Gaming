<?php
  include "conn.php";

   $nome = $_POST['nome']?? "";
   $telefone = desformatador("phone", $_POST['telefone'] ?? "");
   $email = $_POST['email']?? "";
   $mensagem = $_POST['mensagem']?? "";

   
  if(!$nome && !$telefone && !$email){
      echo "Preencha os campos obrigatórios";
      exit;
  }

  $sql = "INSERT INTO contato (nome, telefone, email, mensagem) VALUES ( ?, ?, ?, ?)";

  $stmt = $conn->prepare($sql);

  if(!$stmt){
   echo "Erro ao preparar SQL:" .
   $conn->error;
   exit;
  }
  $stmt->bind_param("ssss", $nome, $telefone, $email, $mensagem);

  if(!$stmt->execute()){
    echo "Erro ao enviar mensagem:" .
    $stmt->error;
    exit;
  }

  echo "Mensagem enviada com successo";
 ?>
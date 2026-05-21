<?php
  include "conn.php";
    $id = $_POST['id'] ?? null;
   $nome = $_POST['nome']?? "";
   $telefone = desformatador("phone", $_POST['telefone'] ?? "");
   $email = $_POST['email']?? "";
   $mensagem = $_POST['mensagem']?? "";

   if(!$id){
    echo "ID do contato não fornecido";
   exit;
}

   
  if(!$nome && !$telefone && !$email){
      echo "Preencha os campos obrigatórios";
      exit;
  }

  $sql = "UPDATE contato SET nome = ?, telefone = ?, email = ?, mensagem = ? WHERE id = ?";

  $stmt = $conn->prepare($sql);

  if(!$stmt){
   echo "Erro ao preparar SQL:" .
   $conn->error;
   exit;
  }
  $stmt->bind_param("ssssi", $nome, $telefone, $email, $mensagem, $id);

  if(!$stmt->execute()){
    echo "Erro ao atualizar mensagem:" .
    $stmt->error;
    exit;
  }

  echo "Mensagem atualizada com successo";
 ?>
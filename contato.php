
<?php
    include "assets/php/head.php";

    $viewDados = $_GET['view'] ?? null;
    $deleteDados = $_GET['delete'] ?? null;
    $editDados = $_GET['edit'] ?? null;
    if($deleteDados){
      $id = $_GET['id'] ?? null;
        if(!$id){
            die("ID do contato não fornecido");
        } 

        $sql = "DELETE FROM contato WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if(!$stmt){
            die("Erro na preparação da consulta: " . $conn->error);
        }
        $stmt->bind_param("i", $id);
        if(!$stmt->execute()){
            die("erro na execução da consulta: " . $stmt->error);
        }

        echo "
        <script>
        alert('excluido com sucesso');    
        window.location.href = 'contato.php?view=1';
        </script>";
    }

    // if ($editDados){
    //     $id = $_GET['id'] ?? null;
          
    //     if(!$id){
    //     die("Id do contato não fornecido");}
    // }

?>

   <main class="container contact-form">   
    <?php if($viewDados){
        $sql = "SELECT * FROM contato";

        $stmt = $conn->prepare($sql);
        if(!$stmt){
            die("Erro na preparação da consulta" . $conn->error);
        }
        if(!$stmt->execute()){
            die("erro na preparação da consulta: " . $stmt->error);
        }
            $query = $stmt->get_result();    
        ?>
   <a href="contato.php" class="btn btn-link">Voltar</a>
    <h2>Lista de contato</h2> 
    <table class="table">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Telefone</th>
                <th>E-mail</th>
                <th>Mensagem</th>
                <th>Ações</th>
            </tr>
        </thead>
    <tbody>
        <?php
       if($query->num_rows === 0){
        echo "<tr style='text-align: center'><td colspan= '5'>Nenhum contato encontrado.</td></tr>";
       }
       while($row = $query->fetch_assoc()){
        ?>
        <tr>
            <td><?php echo $row['nome']; ?></td>
            <td> <?php echo $row['telefone']; ?> </td>
            <td><?php echo $row['email']; ?></td>
            <td> <?php echo $row['mensagem']; ?> </td>
            <td>
                <a href="?edit=1&id=<?php echo $row['id']; ?>">Editar
</a>
    <a href="?delete=1&id=<?php echo $row['id']; ?>">Excluir
    </a>
</tr>            
<?php } ?>
     </tbody>
    </table>
        <?php
        $stmt->close();
    }elseif($editDados){
       
    $id = $_GET['id'] ?? null;
    if(!$id){
        die("Id do contato nao fornecido.");
    }   

    $sql = "SELECT * FROM contato WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if(!$stmt){
        die("Erro na Preparação da consulta " . $conn->error);
    }
    $stmt->bind_param("i", $id);
    if(!$stmt->execute()){
        die("Erro na execução da consulta " . $stmt->error);
    }
    $query = $stmt->get_result();
    if($query->num_rows === 0){
        die("Contato não encontrado");
    }

    $row = $query->fetch_assoc();
       ?> 
       <form id="formContatoEdit">
        <input type="hidden" name="id" value="<?= $id ?>">
            <h2>Editar contato</h2>
            <small>Editar informações do id: <?= $id ?></small> <br><br>
        <label>Nome completo:</label>
        <input type="text" name="nome" id="nome" placeholder="Seu nome completo" required value="<?= $row['nome'] ?>">

        <label>Telefone/Whatsapp:</label> 
        <input type="tel" inputmode="numeric" name="telefone"
        id="telefone" placeholder="(92) 9 99999-99999" required value="<?= $row['telefone'] ?>">

        <label>Email:</label>
        <input type="email" name="email" id="email" placeholder="nome@exemplo.com" required value="<?= $row['email'] ?>">
        <label>Mensagem</label>
    <textarea name="mensagem" id="mensagem" placeholder="Escreva sua mensagem" rows="5"> <?= $row['mensagem'] ?></textarea>

    <button type="submit" id="atualizaDados">Atualizar mensagem</button>
    <a href="?view=1" class="btn btn-link">Voltar</a>
</form>
<?php
    }else{
    ?>
    <h2>Contato</h2>
    <small>Entre em contato conosco preenchendo o formulario abaixo:</small>
    <br><br>
    <form id="formContato">
        <label>Nome completo:</label>
        <input type="text" name="nome" id="nome" placeholder="Seu nome completo" required>

        <label>Telefone/Whatsapp:</label> 
        <input type="tel" inputmode="numeric" name="telefone"
        id="telefone" placeholder="(92) 9 99999-99999" required>

        <label>Email:</label>
        <input type="email" name="email" id="email" placeholder="nome@exemplo.com" required>
        <label>Mensagem</label>
    <textarea name="mensagem" id="mensagem" placeholder="Escreva sua mensagem" rows="5"></textarea>

    <button type="submit" id="enviaDados">Enviar mensagem</button>
    <a href="?view=1" class="btn btn-link">Acessar lista de contatos</a>
    </form>
        <?php } ?>
        </main>

<?php
    include "assets/php/footer.php";
    ?>
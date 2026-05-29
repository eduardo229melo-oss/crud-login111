<?php
include("conexao.php");
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha= $_POST ['senha'];

 $sql = "INSERT INTO usuarios (nome,email,senha)
         VALUES ('$nome','$email','$senha')";
    
    if($conn->query($sql) ===TRUE) {
            header("location: dashboard.php?status=sucesso");
            exit;
                  } else {
                  header("location: dashboard.php?status=erro");
                  exit; 
                }
                ?>
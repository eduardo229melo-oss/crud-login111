<?php
include("conexao.php");
 
if($_POST['acao']=='editar'){
    
$id = $_POST['id'] ;
$nome = $_POST['nome'] ;
$email = $_POST['email'];
$senha = $_POST['senha'];
 
    if(!empty($senha)){
        $sql="UPATE usuarios
        SET nome='$nome',
        email='$email',
        senha='$senha'
        where id=$id";
    } else{
        $sql = "UPDATE usuarios
        SET nome='$nome',
        email='$email'
        WHERE id= $id";
            } 
            if ($conn->query($sql)===TRUE){
                header("location: dashboard.php?status=atualizado");
                exit;
            } else{
                header("location: dashboard.php?status=erro");
                exit;
            }
        
        }



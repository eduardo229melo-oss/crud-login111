<?php
include("conexao.php");
$id= $_GET['id'];

$sql = "DELETE FROM usuarios
WHERE id = $id";

if ($conn->query($sql)===TRUE){
    header("location: dashboard.php?status=excluido");
  exit;
} else {
    header ("location: dashboard.php?status=erro");
    exit;
}
?>
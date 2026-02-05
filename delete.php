<?php
  require 'connect.php';
  if(isset($_POST['id'])){
      $id=$_POST['id'];
      $delete="DELETE FROM tb_student WHERE id='$id'";
      $ex=$conn->query($delete);
  }
?>
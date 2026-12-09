<?php 
include 'conn.php';
session_start();
if(isset($_POST['delete'])){
    $id_delete=$_POST['delete'];
  $delete="DELETE FROM student WHERE id=$id_delete";
  try{
    $check=mysqli_query($conn,$delete);
    $_SESSION['message']="Delete Sucessfully";
    header("Location:view.php");

  }catch(mysqli_sql_exception $e){
    echo $e->getMessage();
    $_SESSION['message']="Can not delete";
    header("Location:view.php");
  }
}

?>
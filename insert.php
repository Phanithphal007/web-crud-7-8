<?php 
include 'conn.php';
session_start();
if(isset($_POST['btn-submit'])){
    $username=$_POST['username'];
    $gender=$_POST['gender'];
    $score=$_POST['score'];
    $insert="INSERT INTO student (name,gender,score) VALUES
    ('$username','$gender',$score)";
    try{
        $check=mysqli_query($conn,$insert);
        $_SESSION['message']="Insert Sucessfully";
        header("Location:view.php");

    }catch(mysqli_sql_exception $e){
        $_SESSION['message']="Cannot Insert ";
        header("Location:view.php");
        echo $e->getMessage();
    }
}

?>
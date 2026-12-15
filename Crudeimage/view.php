<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
        crossorigin="anonymous"></script>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
         <label for="">profile</label>
         <input type="file" name="profile">
         <button name="btn-submit">Submit</button>
    </form>
    
  
    <table class=" table table-bordered" style="width: 500px;">
        <tr>
            <th>ID</th>
            <th>image</th>
            <th> action</th>
        </tr>
        <?php 
    include '../conn.php';
    if(isset($_POST['btn-submit'])){
        $profile_name=$_FILES['profile']['name'];
        $tmp_name=$_FILES['profile']['tmp_name'];
        $insert="INSERT INTO imageprofile (name) VALUES 
        ('$profile_name') ";
        $upload='image/'.$profile_name;
        $check_sql=mysqli_query($conn,$insert);
        $check_file=move_uploaded_file($tmp_name,$upload);
     } 
    ?>

    <?php 
      $select="SELECT name FROM imageprofile;";
      $check_name=mysqli_query($conn,$select);
      while ($result=mysqli_fetch_assoc($check_name)) {
      ?>
     
        <tr>
            <td></td>
            <td >
                 <img style="width:100px ;height:100px;" src="./image/<?=$result['name']?>" alt="">
            </td>
            <td></td>
        </tr>
     <?php
      }
    ?>
    
    </table>
  
</body>
</html>
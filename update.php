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
    <div class="d-flex justify-content-center align-items-center" style="width: 100%; height: 100vh;">
        <?php
        include 'conn.php';
        if (isset($_POST['update'])) {
            $update_id = $_POST['update'];
            $select = "SELECT  id,name,gender,score FROM student WHERE id=$update_id";
            $check = mysqli_query($conn, $select);
            $result = mysqli_fetch_assoc($check);
        ?>

            <form action="update.php" method="post" style="width: 500px; height: 500px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Create Student</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label for="">Username</label>
                        <input type="text" value="<?= $result['name'] ?>" class="form-control" name="name" placeholder="Username">
                        <label for="">Gender</label>
                        <select name="gender" id="" class="form-select">
                            <option value="male" <?= $result['gender'] == 'male' ? 'selected' : '' ?>>Male</option>
                            <option value="female" <?= $result['gender'] == 'female' ? 'selected' : '' ?>>Female</option>
                        </select>
                        <label for="">Score</label>
                        <input type="number" value="<?= $result['score'] ?>" name="score" class="form-control" placeholder="Enter Score">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" value="<?= $result['id'] ?>" name="btn-submit" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </form>



        <?php
        }

        ?>

        <?php
        if (isset($_POST['btn-submit'])) {
            $id = $_POST['btn-submit'];
            $name = $_POST['name'];
            $gender = $_POST['gender'];
            $score = $_POST['score'];
            $update = "UPDATE student SET name='$name',gender='$gender',score=$score 
            WHERE id=$id";
            try {
                $check = mysqli_query($conn, $update);
                 $_SESSION['message']="Update  Sucessfully";
             header("Location:view.php");
            } catch (mysqli_sql_exception $e) {
                echo $e->getMessage();
            }
        }
        ?>

    </div>
</body>

</html>
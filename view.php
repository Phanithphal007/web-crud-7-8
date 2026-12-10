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

    <?php
    session_start();
    if (isset($_SESSION['message'])) {
    ?>
        <h6><?= $_SESSION['message'] ?></h6>
    <?php
    }

    ?>


    <div style="width: 100%; height: 100vh;" class="d-flex justify-content-center mt-5">

        <div class="control " style="width: 600px; ">
            <div class="d-flex justify-content-between">
                <h3>Add Student</h3>
                <button type="button" style="" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    +Add New Student
                </button>
            </div>
            <div>
                <table class="table table-bordered">
                    <tr class="table-dark">
                        <th>ID</th>
                        <th>NAME</th>
                        <th>GENDER</th>
                        <th>SCORE</th>
                        <th>Action</th>
                    </tr>
                    <!-- select from dataBase -->
                    <?php
                    include 'conn.php';
                    $select = "SELECT id,name,gender,score FROM student";
                    $check=mysqli_query($conn,$select);
                    while ($result=mysqli_fetch_assoc($check)) {
                    ?>
                    
                    <tr>
                        <td><?= $result['id'] ?></td>
                        <td><?= $result['name'] ?></td>
                        <td><?= $result['gender'] ?></td>
                        <td><?= $result['score'] ?></td>
                        <td class="d-flex justify-content-center gap-2">
                           <form action="update.php" method="post">
                             <button name="update" value="<?=$result['id']?>" class="btn btn-sm btn-warning">Update</button>
                           </form>
                           <form action="delete.php" method="post">
                               <button name="delete" value="<?= $result['id'] ?>" class="btn btn-sm btn-danger">Delete</button>
                           </form>
                        </td>
                    </tr>
                <?php   
                    }
                    ?>

                </table>

            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form action="insert.php" method="post">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Create Student</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <label for="">Username</label>
                            <input type="text" class="form-control" name="username" placeholder="Username">
                            <label for="">Gender</label>
                            <select name="gender" id="" class="form-select">
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                            <label for="">Score</label>
                            <input type="number" name="score" class="form-control" placeholder="Enter Score">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="btn-submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>

</body>

</html>
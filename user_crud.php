<?php
include './db.php'
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Management</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="d-flex justify-content-between mb-3">
            <h3>User Management</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                + Add User
            </button>
        </div>

        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Address</th>
                    <th>Email</th>

                    <th width="180">Action</th>
                </tr>
            </thead>
            <tbody id="userTable">
                <?php
                $select = "SELECT * FROM `user_tbl`";
                $resul = $conn->query($select);
                while ($row = $resul->fetch_assoc()) {
                    echo '
                     <tr>
                <td>' . $row['user_id'] . '</td>
                <td>' . $row['user_name'] . '</td>
                <td>' . $row['user_gender'] . '</td>
                <td>' . $row['user_address'] . '</td>
                <td>' . $row['user_email'] . '</td>
              
                <td>
                    <button class="btn btn-sm btn-warning editBtn" data-bs-toggle="modal" data-bs-target="#editModal'.$row['user_id'].'">Edit</button>
                    <button class="btn btn-sm btn-danger deleteBtn" data-bs-toggle="modal" data-bs-target="#deleteModal'.$row['user_id'].'">Delete</button>
                </td>
            </tr>
                ';
                echo '
                <div class="modal fade" id="editModal'.$row['user_id'].'">
        <div class="modal-dialog">
            <div class=" modal-content">
                <form method="post" class="modal-content" id="editForm">
                    <div class="modal-header">
                        <h5>Edit User</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input  name="id" value="'.$row['user_id'].'" type="hidden" id="editRow">
                        
                        <input type="text" name="name" value="'.$row['user_name'].'" class="form-control mb-2" id="editName">

                        <input type="text" name="gender" value="'.$row['user_gender'].'" class="form-control mb-2" id="editName">

                        <input type="text" name="address" value="'.$row['user_address'].'" class="form-control mb-2" id="editAddress">
                        <input type="email" name="email" value="'.$row['user_email'].'" class="form-control mb-2" id="editEmail">


                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update"  class="btn btn-success">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
                ';
                echo '
                       <div class="modal fade" id="deleteModal'.$row['user_id'].'">
        <div class="modal-dialog">
            <div class=" modal-content">
                <form method="post" class="modal-content" id="editForm">
                    <div class="modal-header">
                        <h5>Delete User</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                        <input  name="id" value="'.$row['user_id'].'" type="hidden" id="editRow">
                        <h4 class="text-center">Do You Wants To Delete User : '.$row['user_name'].'</h4>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="delete"  class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
                ';
                }
                ?>

            </tbody>
        </table>
    </div>

    <!-- ================= ADD MODAL ================= -->
    <div class="modal fade" id="addModal">
        <div class="modal-dialog">
            <form method="post" class="modal-content" id="addForm">
                <div class="modal-header">
                    <h5>Add User</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="text" name="name" class="form-control mb-2" id="addName" placeholder="Name" required>

                    <select name="gender" class="form-control mb-2" id="addGender">
                        <option value="M">M</option>
                        <option value="F">F</option>
                    </select>

                    <input type="text" name="address" class="form-control mb-2" id="addAddress" placeholder="Address">
                    <input type="email" name="email" class="form-control mb-2" id="addEmail" placeholder="Email">


                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

 
    

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
// add to data to database
if (isset($_POST['add'])) {
    $conn->query("INSERT INTO `user_tbl`(`user_id`, `user_name`, `user_gender`, `user_address`, `user_email`)
         VALUES
         (null,'" . $_POST['name'] . "','" . $_POST['gender'] . "','" . $_POST['address'] . "','" . $_POST['email'] . "')");
}

// update data to database
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $conn->query("UPDATE user_tbl SET 
    user_name='$name',
    user_gender='$gender',
    user_address ='$address',
    user_email='$email' WHERE user_id = $id");
}

// delete user from database

if(isset($_POST['delete'])){
    $id=$_POST['id'];
    $conn->query("DELETE FROM `user_tbl` WHERE user_id=$id");
}
?>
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
            <tr>
                <td>1</td>
                <td>Sok Heng</td>
                <td>M</td>
                <td>Kampot</td>
                <td>heng123@gmail.com</td>
              
                <td>
                    <button class="btn btn-sm btn-warning editBtn" data-bs-toggle="modal" data-bs-target="#editModal">Edit</button>
                    <button class="btn btn-sm btn-danger deleteBtn">Delete</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- ================= ADD MODAL ================= -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <form class="modal-content" id="addForm">
            <div class="modal-header">
                <h5>Add User</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="text" class="form-control mb-2" id="addName" placeholder="Name" required>

                <select class="form-control mb-2" id="addGender">
                    <option value="M">M</option>
                    <option value="F">F</option>
                </select>

                <input type="text" class="form-control mb-2" id="addAddress" placeholder="Address">
                <input type="email" class="form-control mb-2" id="addEmail" placeholder="Email">

               
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= EDIT MODAL ================= -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <form class="modal-content" id="editForm">
            <div class="modal-header">
                <h5>Edit User</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="editRow">

                <input type="text" class="form-control mb-2" id="editName">
                <select class="form-control mb-2" id="editGender">
                    <option value="M">M</option>
                    <option value="F">F</option>
                </select>

                <input type="text" class="form-control mb-2" id="editAddress">
                <input type="email" class="form-control mb-2" id="editEmail">

              
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-success">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

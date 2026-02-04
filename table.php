<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Management</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-lg border-0">

            <!-- Header -->
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-people-fill text-primary"></i> Student Management
                </h5>
                <button id="add" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">
                    <i class="bi bi-plus-circle"></i> Add Student
                </button>
            </div>

            <!-- Body -->
            <div class="card-body">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Profile</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        require 'conn.php';
                        $sql = "SELECT * FROM tbl_student";
                        $result = $conn->query($sql);

                        while ($row = $result->fetch_assoc()) {
                            echo "
                    <tr>
                        <td name='id'>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['gender']}</td>
                        <td>
                            <img src='images/{$row['profile']}' width='40' class='rounded-circle'>
                        </td>
                        <td>
                            <button name='edit' value='{$row['id']}' class='btn btn-sm btn-outline-warning' data-bs-toggle='modal' data-bs-target='#userModal'>
                                <i class='bi bi-pencil-square'></i>
                            </button>
                            <form action='delete.php' method='post' style='display:inline-block;'>
                                    <input type='hidden' name='id' value='{$row['id']}'>
                                    <button type='submit' name='btnDelete' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Are you sure you want to delete this product?\")'>
                                    <i class='bi bi-trash'></i>
                                    </button>
                            </form>
                         </td>
                    </tr>
                    ";
                        }
                        ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-person-plus-fill"></i> Add Student
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <form action="" id="form" method="POST" enctype="multipart/form-data">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRmfgEsISgcMna9mdI-t_XY7o-WkAI0ctitvg&s" alt="" class="img-thumbnail mx-auto d-block mt-3 rounded-circle" width="50">
                    <div class="modal-body">
                        <div class="row">
                            <input type="text" name="id" id="id">
                            <div class="col-md-6 mb-3">
                                <label>Name</label>
                                <input type="text" id="name" name="name" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Gender</label>
                                <select name="gender" id="gender" class="form-select">
                                    <option>Male</option>
                                    <option>Female</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Profile Image</label>
                            <input type="file" id="profile" name="image" class="form-control" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" id="close" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" id="save" class="btn btn-success" data-bs-dismiss="modal">
                            <i class="bi bi-save"></i> Save
                        </button>
                        <button type="button" id="update" name="update" class="btn btn-warning" data-bs-dismiss="modal">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>
<script>
    $(document).ready(function() {
        $('#save').click(function() {
            const name = $('#name').val();
            const gender = $('#gender').val();
            const profile = $('#profile')[0].files[0];
            const imgurl = URL.createObjectURL(profile)
            const formdata = new FormData();
            formdata.append("name", name);
            formdata.append("gender", gender);
            formdata.append("image", profile);
            $.ajax({
                url: "insert.php",
                method: "POST",
                data: formdata,
                contentType: false,
                processData: false,
                success: function(response) {
                    $('#form').trigger("reset");
                    $('tbody').append(`
                    <tr>
                         <td name='id'>${response}</td>
                        <td>${name}</td>
                        <td>${gender}</td>
                        <td>
                            <img src='${imgurl}' width='40' class='rounded-circle'>
                        </td>
                        <td>
                            <button name='update'  class='btn btn-sm btn-outline-warning'>
                                <i class='bi bi-pencil-square'></i>
                            </button>
                            <form action='delete.php' method='post' style='display:inline-block;'>
                                    <input type='hidden' name='id'>
                                    <button type='submit' name='btnDelete' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Are you sure you want to delete this product?\")'>
                                    <i class='bi bi-trash'></i>
                                    </button>
                            </form>
                        </tr>
                    `);
                }
            });
        });
        $('#add').click(function() {
            $('#save').show()
            $('#update').hide()
            $('#form').attr('action', 'insert.php')
            $('#form').trigger('reset')
        });
        $(document).on('click', 'button[name="edit"]', function() {
            $('#save').hide()
            $('#update').show()
            $('.modal-title').text('Update Student')
            $('#form').attr('action', 'update.php')
            const row = $(this).closest('tr');
            const id = row.find('td:eq(0)').text().trim()
            const name = row.find('td:eq(1)').text().trim()
            const gender = row.find('td:eq(2)').text().trim()

            $('#id').val(id)
            $('#name').val(name)
            $('#gender').val(gender)
            // $('#profile').val(image)
            $('#update').click(function() {
                const name = $('#name').val();
                const gender = $('#gender').val();
                const profile = $('#profile')[0].files[0];
                const imgurl = URL.createObjectURL(profile)
                const formdata = new FormData();
                formdata.append("name", name);
                formdata.append("gender", gender);
                formdata.append("image", profile);
                $.ajax({
                    url: 'update.php',
                    method: 'POST',
                    data: formdata,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (row.find('td:eq(0)').text().trim() == id) {
                            row.find('td:eq(1)').text(name)
                            row.find('td:eq(2)').text(gender)
                            row.find('td:eq(3) img').attr('src', imgurl)
                        }
                    }
                });
            });

        })
    });
</script>
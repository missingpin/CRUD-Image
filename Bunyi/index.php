<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Project</title>
    <link rel="stylesheet" href="./vendor/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.7/css/dataTables.bootstrap5.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/2.3.7/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.7/js/dataTables.bootstrap5.js"></script>
    <script src="https://code.jquery.com"></script>
</head>

<body>
    <?php
    include './insert-modal.php';
    include './edit-modal.php';
    ?>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
        Insert Data
    </button>
    <table id="table-information" class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $connection = mysqli_connect("localhost", "root", "", "informationdb");
            $query = "SELECT * FROM userinfo";
            $result = mysqli_query($connection, $query);
            if (mysqli_num_rows($result) > 0) {
                foreach ($result as $data) {
                    ?>
                    <tr>
                        <td><?php echo $data['id'] ?></td>
                        <td><?php (!empty($data['image'])) ?>
                            <img src="uploads/<?php echo $data['image']; ?>" width="60" height="60" class="rounded shadow-sm"
                                style="object-fit: cover; display: block;">
                        </td>
                        <td><?php echo $data['name'] ?></td>
                        <td><?php echo $data['email'] ?></td>
                        <td><?php echo $data['phone'] ?></td>
                        <td><?php echo $data['address'] ?></td>
                        <td>
                            <button id="btnDelete" class="btn btn-danger" value="<?php echo $data['id'] ?>">
                                <i class="fa-solid fa-trash"></i>
                            </button>

                            <button id="btnEdit" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editModal" value="<?php echo $data['id'] ?>">
                                <i class="fa-solid fa-pencil"></i>
                            </button>
                        </td>
                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
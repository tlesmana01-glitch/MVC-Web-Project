<?php
include "model.php";
$model = new Model();
$rows = $model->getOffices();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Offices</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php include "navbar.php"; ?>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold text-primary">Office List</h2>
            <a href="view_addoffice.php" class="btn btn-success">+ Add Office</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover table-bordered mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th><th>Name</th><th>Address</th><th>City</th><th>Phone</th><th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $rows->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['name'] ?></td>
                            <td><?= $row['address'] ?></td>
                            <td><?= $row['city'] ?></td>
                            <td><?= $row['phone'] ?></td>
                            <td>
                                <a href="controller.php?delete_office=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this office?');">Delete</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>

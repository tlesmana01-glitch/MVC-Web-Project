<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php include "navbar.php"; ?>

    <div class="container">
        <div class="card shadow-sm mt-3">
            <div class="card-header bg-primary text-white fw-bold">Add Employee</div>
            <div class="card-body">
                <form method="POST" action="controller.php">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <button type="submit" name="submit_employee" class="btn btn-success">Save</button>
                    <a href="view_employees.php" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>

</body>
</html>

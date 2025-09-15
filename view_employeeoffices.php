<?php
include "model.php";
$model = new Model();
$relations = $model->getEmployeeOffices();
$employees = $model->getEmployees();
$offices = $model->getOffices();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee - Office Relations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php include "navbar.php"; ?>

    <div class="container">

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white fw-bold">Assign Employee to Office</div>
            <div class="card-body">
                <form method="POST" action="controller.php">
                    <div class="mb-3">
                        <label class="form-label">Employee</label>
                        <select name="employee_id" class="form-select">
                            <?php while ($e = $employees->fetch_assoc()) { ?>
                                <option value="<?= $e['id'] ?>"><?= $e['name'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Office</label>
                        <select name="office_id" class="form-select">
                            <?php while ($o = $offices->fetch_assoc()) { ?>
                                <option value="<?= $o['id'] ?>"><?= $o['name'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <button type="submit" name="submit_relation" class="btn btn-success">Save</button>
                </form>
            </div>
        </div>

        <h2 class="fw-bold text-primary mb-3">Employee–Office List</h2>
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover table-bordered mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th><th>Employee</th><th>Office</th><th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($r = $relations->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $r['id'] ?></td>
                            <td><?= $r['employee'] ?></td>
                            <td><?= $r['office'] ?></td>
                            <td>
                                <a href="controller.php?delete_relation=<?= $r['id'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this relation?');">Delete</a>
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

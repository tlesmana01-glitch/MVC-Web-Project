<?php
include "model.php";
$model = new Model();

if (isset($_POST['submit_employee'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $model->insertEmployee($name, $address, $phone);
    header("Location: view_employees.php");
}

if (isset($_GET['delete_employee'])) {
    $id = $_GET['delete_employee'];
    $model->deleteEmployee($id);
    header("Location: view_employees.php");
}

if (isset($_POST['submit_office'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];
    $model->insertOffice($name, $address, $city, $phone);
    header("Location: view_offices.php");
}

if (isset($_GET['delete_office'])) {
    $id = $_GET['delete_office'];
    $model->deleteOffice($id);
    header("Location: view_offices.php");
}

if (isset($_POST['submit_relation'])) {
    $employee_id = $_POST['employee_id'];
    $office_id = $_POST['office_id'];
    $model->insertEmployeeOffice($employee_id, $office_id);
    header("Location: view_employeeoffices.php");
}

if (isset($_GET['delete_relation'])) {
    $id = $_GET['delete_relation'];
    $model->deleteEmployeeOffice($id);
    header("Location: view_employeeoffices.php");
}
?>

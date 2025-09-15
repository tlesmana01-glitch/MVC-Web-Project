<?php
class Model {
    private $conn;

    function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "latihanmvc");
        if ($this->conn->connect_error) {
            die("DB Connection failed: " . $this->conn->connect_error);
        }
    }

    // Employees
    public function insertEmployee($name, $address, $phone) {
        $sql = "INSERT INTO employees (name, address, phone) VALUES ('$name','$address','$phone')";
        $this->conn->query($sql);
    }

    public function getEmployees() {
        $sql = "SELECT * FROM employees";
        $result = $this->conn->query($sql);
        return $result;
    }

    public function deleteEmployee($id) {
        $sql = "DELETE FROM employees WHERE id=$id";
        $this->conn->query($sql);
    }

    // Offices
    public function insertOffice($name, $address, $city, $phone) {
        $sql = "INSERT INTO offices (name, address, city, phone) VALUES ('$name','$address','$city','$phone')";
        $this->conn->query($sql);
    }

    public function getOffices() {
        $sql = "SELECT * FROM offices";
        $result = $this->conn->query($sql);
        return $result;
    }

    public function deleteOffice($id) {
        $sql = "DELETE FROM offices WHERE id=$id";
        $this->conn->query($sql);
    }

    // Employee–Office Relation
    public function insertEmployeeOffice($employee_id, $office_id) {
        $sql = "INSERT INTO employee_offices (employee_id, office_id) VALUES ('$employee_id','$office_id')";
        $this->conn->query($sql);
    }

    public function getEmployeeOffices() {
        $sql = "SELECT eo.id, e.name AS employee, o.name AS office
                FROM employee_offices eo
                JOIN employees e ON eo.employee_id = e.id
                JOIN offices o ON eo.office_id = o.id";
        $result = $this->conn->query($sql);
        return $result;
    }

    public function deleteEmployeeOffice($id) {
        $sql = "DELETE FROM employee_offices WHERE id=$id";
        $this->conn->query($sql);
    }
}
?>

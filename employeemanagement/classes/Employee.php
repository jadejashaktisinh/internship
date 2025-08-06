<?php
include_once "../includes/db.php";
class Employee
{
    private $id;
    private $conn;

    function __construct($id = null)
    {
        $this->id = $id;
        $db = new Database();
        $this->conn = $db->db;
    }

    function login($email, $password)
    {

        $sql = "SELECT id,email,password from employees where email = ?";
        $st = $this->conn->prepare($sql);
        $st->bind_param("s", $email);

        $st->execute();
        $result = $st->get_result();
        if ($result->num_rows == 0) {
            echo json_encode(["status" => false, "msg" => 'email does not exist', "type" => 'emailError']);
            die();
        } else {

            $row = $result->fetch_assoc();
            if (md5($password) ==  $row["password"]) {
                $_SESSION["user_id"] = $row["id"];
                unset($_SESSION["role"]);
                if ($_POST["remember"] == "true") {

                    setcookie("user_id", $row["id"], time() + 86400, "/");
                }
                echo json_encode(["status" => true, "msg" => 'logiin', "type" => "employee"]);
            } else {
                echo json_encode(["status" => false, "msg" => 'password is wrong', "type" => 'passwordError']);
                die();
            }
        }
    }
    function getData()
    {
        $id = $this->id;

        $sql = "SELECT e.id ,e.name,e.email,e.department_id,e.designation_id,e.joining_date,e.gender,d.name AS department_name,des.title,e.salary FROM employees AS e 
                         INNER JOIN departments AS d ON e.department_id = d.id
                         INNER JOIN designations AS des ON e.designation_id = des.id
                         WHERE e.id = $id";

        $sqlSalary = "SELECT e.id,s.amount,SUM(s.amount) as Total,s.type,s.date_paid, DATE_FORMAT(s.date_paid, '%Y-%m') AS month_year FROM employees AS e 
                               INNER JOIN salaries AS s ON e.id = s.employee_id
                               where e.id = $id GROUP BY month_year , s.type 
                               ORDER BY s.date_paid DESC";


        $result = $this->conn->execute_query($sql);
        $salary = $this->conn->execute_query($sqlSalary);
        $data = array();
        $salary_data = array();


        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        while ($row = $salary->fetch_assoc()) {

            $date =  date("m/Y", strtotime($row["month_year"]));


            $salary_data[$date][$row["type"]] = ["date" => $row["date_paid"], "type" => $row["type"], "total" => $row["Total"]];
        }

        echo json_encode(["data" => $data, "salary_data" => $salary_data]);
    }

    // function getAllEmployee(){

    //     $data = array();
    //     $sql = "SELECT e.id ,e.name,e.email,d.name AS department_name,des.title,e.salary FROM employees AS e 
    //                 INNER JOIN departments AS d ON e.department_id = d.id
    //                 INNER JOIN designations AS des ON e.designation_id = des.id

    //                 ";

    //     $result = $this->conn->execute_query($sql);

    //     if ($result->num_rows > 0) {
    //         while ($row = $result->fetch_assoc()) {
    //             $data[] = $row;
    //         }
    //     }
    //     echo json_encode(["data" => $data]);
    // }
    function getAllEmployee()
    {
        $columns = [
            'e.id',
            'e.name',
            'e.email',
            'd.name',
            'des.title',
            'e.salary'
        ];

        $draw = intval($_POST['draw'] ?? 0);
        $start = intval($_POST['start'] ?? 0);
        $length = intval($_POST['length'] ?? 10);
        $searchValue = $_POST['search']['value'] ?? '';

        $orderColumnIndex = intval($_POST['order'][0]['column'] ?? 0);
        $orderDir = $_POST['order'][0]['dir'] ?? 'asc';
        $orderColumn = $columns[$orderColumnIndex] ?? 'e.id';
        $searchSql = " WHERE 1=1 ";
        $params = [];
        $types = "";

        if (!empty($searchValue)) {
            $searchSql .= " AND (e.name LIKE ? OR e.email LIKE ? OR d.name LIKE ? OR des.title LIKE ?)";
            $searchTerm = "%" . $searchValue . "%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $types .= "ssss";
        }


        if (!empty($_POST['department_id'])) {
            $searchSql .= " AND e.department_id = ?";
            $params[] = $_POST['department_id'];
            $types .= "i";
        }

        if (!empty($_POST['designation_id'])) {
            $searchSql .= " AND e.designation_id = ?";
            $params[] = $_POST['designation_id'];
            $types .= "i";
        }


        $sqlCountAll = "SELECT COUNT(*) as total FROM employees";
        $totalResult = $this->conn->query($sqlCountAll);
        $totalRecords = $totalResult->fetch_assoc()['total'];


        $sqlCountFiltered = "SELECT COUNT(*) as total FROM employees e 
        INNER JOIN departments d ON e.department_id = d.id
        INNER JOIN designations des ON e.designation_id = des.id
        $searchSql";

        $stmtFiltered = $this->conn->prepare($sqlCountFiltered);
        if (!empty($params)) $stmtFiltered->bind_param($types, ...$params);
        $stmtFiltered->execute();
        $filteredResult = $stmtFiltered->get_result();
        $totalFiltered = $filteredResult->fetch_assoc()['total'];
        $stmtFiltered->close();


        $sql = "SELECT e.id, e.name, e.email, d.name AS department_name, des.title, e.salary 
            FROM employees e 
            INNER JOIN departments d ON e.department_id = d.id 
            INNER JOIN designations des ON e.designation_id = des.id 
            $searchSql 
            ORDER BY $orderColumn $orderDir 
            LIMIT ?, ?";

        $stmt = $this->conn->prepare($sql);


        $params[] = $start;
        $params[] = $length;
        $types .= "ii";

        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        $stmt->close();

        echo json_encode([
            "draw" => $draw,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalFiltered,
            "data" => $data
        ]);
    }


    function leaveApply($date, $reason)
    {
        $sql = "INSERT INTO attendance(employee_id ,date ,status,reason,leave_status) VALUES(?,?,?,?,?)";
        $st = $this->conn->prepare($sql);
        $status = "Leave";
        $leave_status = "Pending";
        $st->bind_param("issss", $this->id, $date, $status, $reason, $leave_status);

        try {
            $result = $st->execute();

            echo json_encode(["status" => 1, "msg" => "lave applyied"]);
        } catch (Exception $e) {

            if ($this->conn->errno === 1062) {

                echo json_encode(["status" => 0, "msg" => "Leave cannot be applied. The selected date is already marked as Present, Absent, or Leave Applied."]);
                die();
            }
            echo json_encode(["status" => 0, "msg" => "somehing went wrrong"]);
        }
    }

    function clockIn($check_in, $id)
    {

        if (empty($id)) {

            $sql = "INSERT INTO attendance(employee_id ,date,status,check_in,last_check_in) VALUES (?,?,?,?,?)";
            $date = date("Y-m-d");
            $status = "Present";
            $st = $this->conn->prepare($sql);
            $st->bind_param("issss", $this->id, $date, $status, $check_in, $check_in);
            $result = $st->execute();

            if ($result) {
                echo json_encode(["id" => $this->conn->insert_id]);
            }
        } else {
            $sql = "UPDATE  attendance SET last_check_in = ? WHERE id = ?";
            $st = $this->conn->prepare($sql);
            $st->bind_param("si", $check_in, $id);
            $result = $st->execute();

            if ($result) {
                echo json_encode(["id" => $id]);
            }
        }
    }
    function clockOut($clockout, $id)
    {

        $sql = "UPDATE attendance SET check_out = ?  WHERE id = ? ";
        $st = $this->conn->prepare($sql);
        $st->bind_param("si", $clockout, $id);
        $result = $st->execute();

        if ($result) {
            $sql = "UPDATE attendance 
SET hours = SEC_TO_TIME(
    TIME_TO_SEC(IFNULL(hours, '00:00:00')) + 
    TIME_TO_SEC(TIMEDIFF(check_out, last_check_in))
)
WHERE id = ?";
            $st = $this->conn->prepare($sql);
            $st->bind_param("i",  $id);
            $isUpdated = $st->execute();
            if ($isUpdated) {
                echo json_encode(["status" => 1, "msg" => "updated"]);
            }
        }
    }

    function getGender()
    {
        $sql = "SELECT gender ,COUNT(id) AS total FROM employees GROUP BY gender";
        $result = $this->conn->execute_query($sql);

        return $result;
    }

    function getLeave(?string $type, $id)
    {
        if ($type == "all") {

            $sql = "SELECT employees.name, employees.id,attendance.id AS att_id, attendance.date,attendance.reason, attendance.status, attendance.leave_status,designations.title,departments.name AS department_name FROM `attendance` INNER JOIN employees ON employees.id = attendance.employee_id INNER JOIN departments ON departments.id = employees.department_id INNER JOIN designations ON designations.id = employees.designation_id WHERE employees.id = $id  AND status IN ('Leave','Absent')";
        } else {
            $sql = "SELECT employees.name, employees.id,attendance.id AS att_id, attendance.date,attendance.reason, attendance.status, attendance.leave_status,designations.title,departments.name AS department_name FROM `attendance` INNER JOIN employees ON employees.id = attendance.employee_id INNER JOIN departments ON departments.id = employees.department_id INNER JOIN designations ON designations.id = employees.designation_id where leave_status = 'Pending'";
        }
        $result = $this->conn->execute_query($sql);


        return $result;
    }
}

<?php
include_once "../includes/db.php";


class Admin
{

    private $id;
    private $conn;

    function __construct($id = null)
    {
        $this->id = $id;
        $db = new Database();
        $this->conn = $db->db;
    }

    function login($username,$password)
    {
        $sql = "SELECT id,username,password,role from users where username = ?";
        $st = $this->conn->prepare($sql);
        $st->bind_param("s", $username);

        $st->execute();
        $result = $st->get_result();
        if ($result->num_rows == 0) {
            echo json_encode(["status" => false, "msg" => 'email does not exist', "type" => 'emailError']);
            die();
        } else {

            $row = $result->fetch_assoc();
            if (md5($password) ===  $row["password"]) {
                $_SESSION["user_id"] = $row["id"];
                $_SESSION["role"] = $row["role"];
                if ($_POST["remember"] === "true") {

                    setcookie("user_id", $row["id"], time() + 86400, "/");
                    setcookie("role", $row["role"], time() + 86400, "/");
                }
                echo json_encode(["status" => true, "msg" => 'logiin']);
            } else {
                echo json_encode(["status" => false, "msg" => 'password is wrong', "type" => 'passwordError']);
                die();
            }
        }
    }

    function getAttendance($type)
    {

        if ($type == "chart") {

            $sql = "SELECT e.id ,DATE_FORMAT(a.date, '%Y-%m') AS year_month_formatted,a.status,COUNT(a.status) AS total FROM employees AS e 
            INNER JOIN attendance AS a ON a.employee_id = e.id WHERE e.id = $this->id
            GROUP BY year_month_formatted,a.status";
        } else {
            $sql = "SELECT e.id, a.date AS year_month_formatted,a.status,a.check_in,a.check_out,a.reason,a.hours FROM employees AS e 
            INNER JOIN attendance AS a ON a.employee_id = e.id WHERE e.id = $this->id ";

        }

        $result = $this->conn->execute_query($sql);

        $att = array();

        $present = array(
            "Jan" => 0,
            "Feb" => 0,
            "Mar" => 0,
            "Apr" => 0,
            "May" => 0,
            "Jun" => 0,
            "Jul" => 0,
            "Aug" => 0,
            "Sep" => 0,
            "Oct" => 0,
            "Nov" => 0,
            "Dec" => 0
        );
        $leave = array(
            "Jan" => 0,
            "Feb" => 0,
            "Mar" => 0,
            "Apr" => 0,
            "May" => 0,
            "Jun" => 0,
            "Jul" => 0,
            "Aug" => 0,
            "Sep" => 0,
            "Oct" => 0,
            "Nov" => 0,
            "Dec" => 0
        );


        if ($type == "chart") {

            while ($row = $result->fetch_assoc()) {

                $month = date("M", strtotime($row["year_month_formatted"]));
                if ($row["status"] == "Present") {

                    $att[$month]["present"] = $row["total"];
                    $present[$month] = $row["total"];
                } else {
                    $att[$month]["leave"] = $row["total"];
                    $leave[$month] = $row["total"];
                }
            }

            echo json_encode(["present" => $present, "leave" => $leave]);
        } else {
            $data = array();
            $leave_data = array();
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
          
            echo  json_encode(["data" => $data]);
        }
    }

    function addEmploye($name, $email, $password, $gender, $department_id, $deignation_id, $joining_date, $salary)
    {
        $sql = "INSERT INTO employees(name,email,password,gender,department_id,designation_id,joining_date,salary)
        VALUES(?,?,?,?,?,?,?,?)";

        $st = $this->conn->prepare($sql);
        $hashed_password = md5($password);
        $st->bind_param("ssssiisi", $name, $email, $hashed_password, $gender, $department_id, $deignation_id, $joining_date, $salary);


     try{
        $st->execute();
        return json_encode(["status" => 1, "msg" => "employee added successfullly"]);
     }catch(mysqli_sql_exception $e){
         return json_encode(["status" => 0, "error" => $st->error]);
            die();
     }


    }

    function deleteEmployee()
    {
        $sql = "DELETE FROM employees WHERE id = $this->id";

        $result = $this->conn->execute_query($sql);
        if ($result) {
            echo json_encode(["status" => 1, "msg" => "deleted sucssessfully"]);
        } else {
            echo json_encode(["status" => 0, "msg" => "error occured"]);
        }
    }
    function updateEmployee($name, $email, $gender, $department_id, $designation_id, $salary)
    {

        $sql = "UPDATE `employees` 
                SET name=?,
                    email=?,
                    gender=?,
                    department_id=?,
                    designation_id=?,
                    salary=? 
                WHERE id = ?";

        $st = $this->conn->prepare($sql);
        $st->bind_param("sssiiii", $name, $email, $gender, $department_id, $designation_id, $salary, $this->id);

        if ($result = $st->execute()) {
            echo "success";
        }
    }

    function paySalary($id,$amount,$date,$type){
        $sql = "INSERT INTO salaries(employee_id,amount,date_paid,type) VALUES(?,?,?,?)";
        $st = $this->conn->prepare($sql);
        $st->bind_param("iiss",$id,$amount,$date,$type);
        $result = $st->execute();
        if($result){
            echo "paid";
        }
    }

    function handleLevae($id,$type){
        $sql = "UPDATE attendance SET leave_status = ? WHERE id =?";

        $st = $this->conn->prepare($sql);
        $st->bind_param("si",$type,$id);
        if($st->execute()){
                return ["status"=>1,"msg"=>"leave $type"];
        }else{
            return ["status"=>0,"msg"=>"errororoor"];

        }
    }
}

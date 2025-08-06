<?php

        include_once "../includes/db.php";

        class Department{

            private $conn;

            function __construct()
            {
                    $db = new Database();
                    $this->conn = $db->db;
                
            }

            function getDepartments(){

                    $sql = "SELECT id , name FROM departments";

                    $result = $this->conn->execute_query($sql);
                    $data = array();

                    while($row = $result->fetch_assoc()){
                        $data[] = $row;
                    }

                    return $data;
            }
             function getDepartment($id){

                    $sql = "SELECT id , name FROM departments WHERE id = $id";

                    $result = $this->conn->execute_query($sql);
                  

                    return $result->fetch_assoc()["name"];
            }
            function getEmloyee(){
                $sql = "SELECT departments.name , COUNT(employees.id) AS total FROM departments INNER JOIN employees ON departments.id = employees.department_id GROUP BY departments.id;
                ";
                $result = $this->conn->execute_query($sql);
                return $result;
            }

        }


?>
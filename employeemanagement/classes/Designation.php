<?php
         include_once "../includes/db.php";

        class Designation{

            private $conn;

            function __construct()
            {
                    $db = new Database();
                    $this->conn = $db->db;
                
            }

            function getDesignation(){

                    $sql = "SELECT id , title FROM designations";

                    $result = $this->conn->execute_query($sql);
                    $data = array();

                    while($row = $result->fetch_assoc()){
                        $data[] = $row;
                    }

                    return $data;
            }
               
             function getDes($id){

                    $sql = "SELECT id , title FROM designations WHERE id = $id";

                    $result = $this->conn->execute_query($sql);
                  

                    return $result->fetch_assoc()["title"];
            }

            function getEmloyee(){
                $sql = "SELECT designations.title , COUNT(employees.id) AS total FROM designations INNER JOIN employees ON designations.id = employees.designation_id GROUP BY designations.id;
                ";
                $result = $this->conn->execute_query($sql);
                return $result;
            }

        }
?>
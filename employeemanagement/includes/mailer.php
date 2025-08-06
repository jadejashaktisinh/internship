<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';
    function sendMail($name, $email, $department_name, $designation_name, $joining_date, $salary){
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'mail.qrolic.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'shaktisinh.jadeja@qrolic.com';
        $mail->Password   = 'jadeja@qrolic';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];

        $mail->setFrom('shaktisinh.jadeja@qrolic.com', 'Jadeja Shaktisinh');
        $mail->addAddress('shaktisinh.jadeja@qrolic.com', 'Jadeja Shaktisinh');

        $mail->isHTML(true);
        $mail->Subject = 'New Employee Added: ' . $name;

       
        $mail->Body = "
            <h2> New Employee Information</h2>
            <table cellpadding='8' cellspacing='0' border='1' style='border-collapse:collapse; font-family: Arial, sans-serif; font-size: 14px;'>
                <tr><th>Name</th><td>{$name}</td></tr>
                <tr><th>Email</th><td>{$email}</td></tr>
                <tr><th>Department</th><td>{$department_name}</td></tr>
                <tr><th>Designation</th><td>{$designation_name}</td></tr>
                <tr><th>Joining Date</th><td>{$joining_date}</td></tr>
                <tr><th>Salary</th><td>{$salary}</td></tr>
            </table>
        ";

       
        $mail->AltBody = "New Employee Information:\n" .
                         "Name: {$name}\n" .
                         "Email: {$email}\n" .
                         "Department: {$department_name}\n" .
                         "Designation: {$designation_name}\n" .
                         "Joining Date: {$joining_date}\n" .
                         "Salary: {$salary}";

        $mail->SMTPDebug = 0; 

        $mail->send();
      
    } catch (Exception $e) {
        echo "Email could not be sent. Error: {$mail->ErrorInfo}";
    }
}

?>
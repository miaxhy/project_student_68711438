<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

// ตั้งค่าการเชื่อมต่อฐานข้อมูล
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "student_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // ดึงข้อมูลนักศึกษา
    $sql = "SELECT * FROM students ORDER BY student_id DESC";
    $result = $conn->query($sql);
    $students = [];
    while($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    echo json_encode($students);

} elseif ($method === 'POST') {
    // เพิ่มข้อมูลนักศึกษา
    $data = json_decode(file_get_contents("php://input"));
    
    if(!empty($data->first_name) && !empty($data->last_name) && !empty($data->faculty)) {
        $stmt = $conn->prepare("INSERT INTO students (first_name, last_name, phone, email, faculty) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $data->first_name, $data->last_name, $data->phone, $data->email, $data->faculty);
        
        if($stmt->execute()) {
            echo json_encode(["message" => "บันทึกข้อมูลนักศึกษาสำเร็จ!"]);
        } else {
            echo json_encode(["error" => "เกิดข้อผิดพลาด: " . $conn->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["error" => "กรุณากรอกข้อมูลให้ครบถ้วน"]);
    }
}
$conn->close();
?>
<?php
include 'include/connection.php';

if (isset($_GET['m_id'])) {
    $college_id = $_GET['m_id'];

    $query = "SELECT * FROM tbl_student WHERE major_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $college_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $majors = [];
    while ($row = $result->fetch_assoc()) {
        $majors[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($majors);
}
?>

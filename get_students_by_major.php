<?php
include 'include/connection.php';
include 'include/security.php';

if (isset($_GET['m_id'])) {
    $major_id = sanitize_input_int($_GET['m_id']);

    if ($major_id > 0) {
        $query = "SELECT id, std_name, acadimic_no FROM tbl_student WHERE major_id = ? AND is_active = 1 ORDER BY std_name ASC";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $major_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = [
                'id' => $row['id'],
                'std_name' => $row['std_name'],
                'acadimic_no' => $row['acadimic_no']
            ];
        }
        $stmt->close();

        header('Content-Type: application/json');
        echo json_encode($students);
    } else {
        header('Content-Type: application/json');
        echo json_encode([]);
    }
} else {
    header('Content-Type: application/json');
    echo json_encode([]);
}
?>

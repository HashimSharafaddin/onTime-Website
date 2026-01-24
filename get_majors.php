<?php
include 'include/connection.php';
include 'include/security.php';

if (isset($_GET['college_id'])) {
    $college_id = sanitize_input_int($_GET['college_id']);

    if ($college_id > 0) {
        $query = "SELECT id, m_name, code FROM tbl_major WHERE college_id = ? AND status = 1 ORDER BY m_name ASC";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $college_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $majors = [];
        while ($row = $result->fetch_assoc()) {
            $majors[] = [
                'id' => $row['id'],
                'm_name' => $row['m_name'],
                'code' => $row['code']
            ];
        }
        $stmt->close();

        header('Content-Type: application/json');
        echo json_encode($majors);
    } else {
        header('Content-Type: application/json');
        echo json_encode([]);
    }
} else {
    header('Content-Type: application/json');
    echo json_encode([]);
}
?>

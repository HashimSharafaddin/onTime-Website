<?php
include '../include/connection.php';

$studentId = $_GET['student_id'];
$classId = $_GET['class_id'];

//$sql_details = "SELECT
//                    l.lec_code AS LectureCode,
//                    l.lec_date AS LectureDate,
//                    CASE WHEN la.student_id IS NOT NULL THEN 'Present' ELSE 'Absent' END AS AttendanceStatusNm,
//                    CASE WHEN la.student_id IS NOT NULL THEN '1' ELSE '0' END AS AttendanceStatus
//                FROM tbl_lectures l
//                LEFT JOIN tbl_lecture_dtl la ON l.lec_code = la.lec_code AND la.student_id = '$studentId'
//                WHERE l.class_id = '$classId'
//                ORDER BY l.lec_date";


$sql_details = "
            SELECT
                 l.lec_code AS LectureCode,
                 l.lec_date AS LectureDate,
                 s.student_id,
                 CASE WHEN la.student_id IS NOT NULL THEN 'Present' ELSE 
                 (CASE
                  WHEN EXISTS (SELECT 1 FROM tbl_excuses ex WHERE ex.student_id = s.student_id AND ex.lec_code = l.lec_code AND ex.approve_flag=1)
                 THEN 'Excuse' ELSE 'Absent' END) 
                 END AS AttendanceStatusNm,
                 CASE WHEN la.student_id IS NOT NULL THEN '1' ELSE 
                (CASE
                  WHEN EXISTS (SELECT 1 FROM tbl_excuses ex WHERE ex.student_id = s.student_id AND ex.lec_code = l.lec_code AND ex.approve_flag=1)
                 THEN '2' ELSE '0' END) 
                 END AS AttendanceStatus
             FROM tbl_lectures l
             JOIN tbl_class_students s ON s.class_id = l.class_id
             LEFT JOIN tbl_lecture_dtl la ON l.lec_code = la.lec_code AND la.student_id = s.student_id
             WHERE l.class_id = '$classId' AND s.student_id = '$studentId'
             ORDER BY l.lec_date";

$result_details = mysqli_query($conn, $sql_details);

if (mysqli_num_rows($result_details) > 0) {
    echo '<table class="attendance-table">';
    echo '<thead><tr> <th>Lecture Date</th><th>Status</th></tr></thead>';
    echo '<tbody>';
    while ($row_details = mysqli_fetch_assoc($result_details)) {
        $statusColor = ($row_details['AttendanceStatus'] == '1') ? 'green' : ( ($row_details['AttendanceStatus'] == '2') ? 'blue' : 'red'); // Determine color


        echo '<tr>';
//        echo '<td>' . $row_details['LectureCode'] . '</td>';
        echo '<td>' . $row_details['LectureDate'] . '</td>';
        echo '<td style="color: ' . $statusColor . '">' . $row_details['AttendanceStatusNm'] . '</td>'; // Apply color

        echo '</tr>';
    }
    echo '</tbody></table>';
} else {
    echo '<p>No attendance details found for this subject.</p>';
}

mysqli_close($conn);
?>
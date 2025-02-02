<?php

//echo 'Hello, this is PHP.'

?>

<?php
include 'include/connection.php';
include 'image/baseurl.php';
//include 'action/time.php';
//define('img_content', $image_content);
//define('img_chapter', $image_chapter);
//define('img_author', $image_author);



 if (isset($_GET['getInstructorClasses'])){

//    $userID = $_GET['requestParams'];
     $requestParams = isset($_GET['requestParams']) ? urldecode($_GET['requestParams']) : '{}';

     // Decode the JSON into an associative array
     $params = json_decode($requestParams, true);

     // Check for JSON decoding errors
     if (json_last_error() !== JSON_ERROR_NONE) {
         echo json_encode(['error' => 'Invalid JSON format in requestParams']);
         exit;
     }

     // Access parameters
     if (isset($params['instructorID'])) {
         $userID = $params['instructorID'];



     $query = "
                SELECT s.*, sbj_name, sbj_code, inst_name,
                (SELECT COUNT(id) from tbl_class_students WHERE class_id = s.id) AS students_count       
            
                FROM tbl_class AS s
                JOIN tbl_subject AS sbj ON sbj.id = s.subject_id
                JOIN tbl_instructor AS i ON s.instructor_id = i.id
                where CURDATE() BETWEEN s.from_date AND s.to_date 
                  AND s.instructor_id = '".$userID."'";
    $sql1 = mysqli_query($conn, $query);
    $name = array();

    while ($students = mysqli_fetch_assoc($sql1)) {

        $comment['classId'] = $students['id'];
        $comment['days'] = $students['days'];
        $comment['fromDate'] = $students['from_date'];
        $comment['toDate'] = $students['to_date'];
        $comment['fromTime'] = $students['from_time'];
        $comment['toTime'] = $students['to_time'];
        $comment['classroomNo'] = $students['classroom_no'];
        $comment['sbj_name'] = $students['sbj_name'];
        $comment['sbj_code'] = $students['sbj_code'];
        $comment['studentsCount'] = $students['students_count'];
        array_push($name, $comment);
    }

    if (empty($name)){
        $result['err_no'] = 1;
        $result['err_msg'] = 'No data'.$userID;
        $response['result'] = $result;
        $data = array('Classes'=> null);
    }
    else {
        $result['err_no'] = 0;
        $result['err_msg'] = 'Success';
        $response['result'] = $result;
        $data = array('Classes'=> $name);
    }

//    $response['Data'] = $data;


     }
     else {
         // Handle missing userID in requestParams
         $result['err_no'] = 1;
         $result['err_msg'] = 'Field instructorID is required';
         $response['result'] = $result;
         $data = array('Classes'=> null);
//         $response['Data'] = $data;
     }

     $response['Data'] = $data;


     header( 'Content-Type: application/json; charset=utf-8' );
    echo $val= str_replace('\\/', '/', json_encode($response,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    die();


}




else if (isset($_GET['getClassesWithStudents'])){

    $requestParams = isset($_GET['requestParams']) ? urldecode($_GET['requestParams']) : '{}';

    // Decode the JSON into an associative array
    $params = json_decode($requestParams, true);

    // Check for JSON decoding errors
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['error' => 'Invalid JSON format in requestParams']);
        exit;
    }

    // Access parameters
    if (isset($params['instructorID'])) {
        $userID = $params['instructorID'];

        $classes_query = "
                SELECT s.*, sbj_name, sbj_code, inst_name,
                (SELECT COUNT(id) from tbl_class_students WHERE class_id = s.id) AS students_count       
            
                FROM tbl_class AS s
                JOIN tbl_subject AS sbj ON sbj.id = s.subject_id
                JOIN tbl_instructor AS i ON s.instructor_id = i.id
                where CURDATE() BETWEEN s.from_date AND s.to_date 
                  AND s.instructor_id = '".$userID."'";
        $sql_classes = mysqli_query($conn, $classes_query);
        $classes_array = array();

        while ($class = mysqli_fetch_assoc($sql_classes)) {
            $c_object['classId'] =       $class['id'];
            $c_object['days'] =          $class['days'];
            $c_object['fromDate'] =      $class['from_date'];
            $c_object['toDate'] =        $class['to_date'];
            $c_object['fromTime'] =      $class['from_time'];
            $c_object['toTime'] =        $class['to_time'];
            $c_object['classroomNo']=    $class['classroom_no'];
            $c_object['sbj_name'] =      $class['sbj_name'];
            $c_object['sbj_code'] =      $class['sbj_code'];
            $c_object['studentsCount'] = $class['students_count'];
            array_push($classes_array, $c_object);
        }

//////////////////////////////////////////////////////////////////////////////////////////////////////////


        $students_query = "
               SELECT s.*, sbj_code,  sbj_name, inst_name ,  st.id as std_id , st.std_name , st.acadimic_no
               FROM tbl_class AS s
               JOIN tbl_subject AS sbj ON sbj.id = s.subject_id
               JOIN tbl_instructor AS i ON s.instructor_id = i.id
               JOIN tbl_class_students AS cs ON s.id = cs.class_id
               JOIN tbl_student AS st ON st.id = cs.student_id
               where CURDATE() BETWEEN s.from_date AND s.to_date AND s.instructor_id = '".$userID."'";
        $sql_student = mysqli_query($conn, $students_query);
        $students_array = array();

        while ($students = mysqli_fetch_assoc($sql_student)) {
            $s_object['classId'] =           $students['id'];
            $s_object['studentName'] =       $students['std_name'];
            $s_object['studentId'] =         $students['std_id'];
            $s_object['studentAcademicNo'] = $students['acadimic_no'];
            $s_object['classroomNo'] =       $students['classroom_no'];
            $s_object['sbjName'] =           $students['sbj_name'];
            $s_object['sbjCode'] =           $students['sbj_code'];
            array_push($students_array, $s_object);
        }


        if (empty($classes_array) && empty($students_array)){
            $result['err_no'] = 1;
            $result['err_msg'] = 'No data';
        }
        else {
            $result['err_no'] = 0;
            $result['err_msg'] = 'Success';
        }

        $data["Classes"]  =  $classes_array;
        $data["Students"] = $students_array;

    }
    else {
        // Handle missing userID in requestParams
        $data["Classes"]  =  [];
        $data["Students"] = [];
        $result['err_no'] = 1;
        $result['err_msg'] = 'Field instructorID is required';

    }

    $response['Data'] = $data;
    $response['result'] = $result;


    header( 'Content-Type: application/json; charset=utf-8' );
    echo $val= str_replace('\\/', '/', json_encode($response,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    die();


}

else if (isset($_POST['transferLectures'])) {

    // Get the raw JSON data from the request body
    $json_input = file_get_contents('php://input');

    // Decode the JSON data
    $data = json_decode($json_input, true);

    // Check if the data is valid JSON
    if ($data === null) {
        http_response_code(400); // Bad Request
        echo json_encode(['error' => 'Invalid JSON data']);
        exit;
    }

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        die(json_encode(["status" => "error", "message" => "Invalid JSON data"]));
    }

// Check if the main array and its items are correctly structured.
    if (isset($data['lecturePostList']) || is_array($data['lecturePostList'])) {


    $success = true; // Flag to track overall success

    foreach ($data['lecturePostList'] as $mainObject) {
        // Validate main object structure
        if (!isset($mainObject['lecCode']) || !isset($mainObject['lecInstructorId']) ||
            !isset($mainObject['lectureDtlList']) || !is_array($mainObject['lectureDtlList'])) {

            $success = false;
            $result['err_no'] = 1;
            $result['err_msg'] = "Invalid main object structure: " . json_encode($mainObject);
            continue; // Skip to the next main object
        }

        $lecCode = $conn->real_escape_string($mainObject['lecCode']);
        $lecInstructorId = $conn->real_escape_string($mainObject['lecInstructorId']);
        $classId = $conn->real_escape_string($mainObject['classId']);
        $subjectCode = $conn->real_escape_string($mainObject['subjectCode']);
        $subjectName = $conn->real_escape_string($mainObject['subjectName']);
        $classRoomNo = $conn->real_escape_string($mainObject['classRoomNo']);
        $lecDate = $conn->real_escape_string($mainObject['lecDate']);
        $dayName = $conn->real_escape_string($mainObject['dayName']);


        $sqlMain = "INSERT INTO tbl_lectures (id, lec_code, class_id, instructor_id, sbj_code, classroom_no, lec_date, day_name, post_date_time) 
                    VALUES (NULL,'$lecCode','$classId','$lecInstructorId','$subjectCode','$classRoomNo','$lecDate','$dayName', current_timestamp());";
        if ($conn->query($sqlMain) !== TRUE) {
            $success = false;
            $result['err_no'] = 1;
            $result['err_msg'] = "Error inserting into main table: " . $conn->error;
            continue; // Skip to the next main object
        }

        $mainId = $conn->insert_id; // Get the ID of the inserted main record

        foreach ($mainObject['lectureDtlList'] as $subObject) {
            // Validate sub object structure
            if (!isset($subObject['lecCode']) || !isset($subObject['studentId'])) {
                $success = false;
                error_log("Invalid sub object structure: " . json_encode($subObject)); // Log the error
                continue; // Skip to the next sub object
            }

            $lecCode = $conn->real_escape_string($mainObject['lecCode']);
            $lecInstructorId = $conn->real_escape_string($mainObject['lecInstructorId']);
            $classId = $conn->real_escape_string($mainObject['classId']);
            $studentAcademicNo = $conn->real_escape_string($subObject['studentAcademicNo']);
            $studentId = $conn->real_escape_string($subObject['studentId']);
            $date = $conn->real_escape_string($subObject['date']);

            // Insert into sub table, linking to the main record
            $sqlSub = "INSERT INTO tbl_lecture_dtl (id, lec_code, class_id, inst_id, student_id, student_academic_no, attendance_date)
                        VALUES (NULL ,'$lecCode','$classId','$lecInstructorId','$studentId','$studentAcademicNo','$date')";
            if ($conn->query($sqlSub) !== TRUE) {
                $success = false;
                $result['err_no'] = 1;
                $result['err_msg'] = "Error inserting into sub table: " . $conn->error;
            }
        }

        if ($success){

            $result['err_no'] = 0;
            $result['err_msg'] =  "Success";
        }
    }



    }
    else {
        $result['err_no'] = 1;
        $result['err_msg'] =  "Missing or invalid 'main_objects' array.";
    }

    $response['Data'] = null;
    $response['result'] = $result;




    header( 'Content-Type: application/json' );
    echo $val= str_replace('\\/', '/', json_encode($response,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    die($val);

}




//else if (isset($_GET['getStudents'])){
//
//
//    $requestParams = isset($_GET['requestParams']) ? urldecode($_GET['requestParams']) : '{}';
//
//// Decode the JSON into an associative array
//
//    $params = json_decode($requestParams, true);
//
//// Check for JSON decoding errors
//
//    if (json_last_error() !== JSON_ERROR_NONE) {
//        echo json_encode(['error' => 'Invalid JSON format in requestParams']);
//        exit;
//
//    }
//
//// Access parameters
//
//    if (isset($params['instructorID'])) {
//        $userID = $params['instructorID'];
//
//
//        $query = "
//               SELECT s.*, sbj_code, inst_name ,  st.id as std_id , st.std_name , st.acadimic_no
//               FROM tbl_class AS s
//               JOIN tbl_subject AS sbj ON sbj.id = s.subject_id
//               JOIN tbl_instructor AS i ON s.instructor_id = i.id
//               JOIN tbl_class_students AS cs ON s.id = cs.class_id
//               JOIN tbl_student AS st ON st.id = cs.student_id
//               where CURDATE() BETWEEN s.from_date AND s.to_date AND s.instructor_id = '".$userID."'";
//        $sql1 = mysqli_query($conn, $query);
//        $name = array();
//
//        while ($students = mysqli_fetch_assoc($sql1)) {
//
//
//            $comment['classId'] = $students['id'];
//            $comment['studentName'] = $students['std_name'];
//            $comment['studentId'] = $students['std_id'];
//            $comment['studentAcademicNo'] = $students['acadimic_no'];
//            $comment['classroomNo'] = $students['classroom_no'];
//            $comment['sbjName'] = $students['sbj_name'];
//            $comment['sbjCode'] = $students['sbj_code'];
//
//            array_push($name, $comment);
//        }
//
//        if ($name==null){
//            $result['err_no'] = 1;
//            $result['err_msg'] = 'No data';
//            $response['result'] = $result;
//            $data = array('Students'=> null);
//            $response['Data'] = $data;
//        }
//        else {
//            $result['err_no'] = 0;
//            $result['err_msg'] = 'Success';
//            $response['result'] = $result;
//            $data = array('Students'=> $name);
//            $response['Data'] = $data;
//        }
//
//    }
//    else {
//        // Handle missing userID in requestParams
//        $result['err_no'] = 1;
//        $result['err_msg'] = 'Field instructorID is required';
//        $response['result'] = $result;
//        $data = array('Students'=> null);
//        $response['Data'] = $data;
//    }
//
//    header( 'Content-Type: application/json; charset=utf-8' );
//    echo $val= str_replace('\\/', '/', json_encode($response,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//    die();
//
//
//
//}




?>






<!--SELECT l.* ,-->
<!--(SELECT COUNT(id) from tbl_class_students where class_id = l.class_id) as studentsCount,-->
<!--(SELECT sbj_name from tbl_subject where sbj_code = l.subj_code) as sbj_name,-->
<!---->
<!--(SELECT COUNT(lec_code) from tbl_lecture_dtl where lec_code = l.lec_code) as presentCount ,-->
<!--(SELECT studentsCount - presentCount) AS absentCount-->
<!--From tbl_lectures l-->


<!--SELECT-->
<!--l.lec_code,-->
<!--l.lec_date,-->
<!--c.classroom_no,-->
<!--c.subject_id,-->
<!--(SELECT sbj_code FROM tbl_subject WHERE id = c.subject_id) sbj_code,-->
<!--(SELECT sbj_name FROM tbl_subject WHERE id = c.subject_id) sbj_name,-->
<!--s.student_id,-->
<!--s.student_acadimic_no,-->
<!--(SELECT std_name FROM tbl_student WHERE id = s.student_id) std_name,-->
<!---->
<!--CASE   WHEN la.student_id IS NOT NULL THEN '1'   ELSE '0'  END AS attendStatusFlag-->
<!--FROM     tbl_class_students s-->
<!--JOIN     tbl_class c ON  c.id = s.class_id-->
<!--JOIN     tbl_lectures l ON  l.class_id = c.id-->
<!--LEFT JOIN    tbl_lecture_dtl la ON s.student_id = la.student_id-->
<!--AND l.lec_code = la.lec_code-->


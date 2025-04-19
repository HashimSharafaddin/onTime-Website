<?php

//echo 'Hello, this is PHP.'

?>

<?php
include 'include/connection.php';
include 'image/baseurl.php';
//include 'action/time.php';
//define('img_content', $image_content);


if (isset($_GET['getRegisteredClasses'])){

    $requestParams = isset($_GET['requestParams']) ? urldecode($_GET['requestParams']) : '{}';
    // Decode the JSON into an associative array
    $params = json_decode($requestParams, true);

    // Check for JSON decoding errors
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['error' => 'Invalid JSON format in requestParams']);
        exit;
    }

    // Access parameters
    if (isset($params['studentID'])) {
        $userID = $params['studentID'];

        $query1 = "
                SELECT s.*, sbj_name, sbj_code, inst_name, 
                cs.student_id , cs.student_acadimic_no AS acadimic_no , 
                (SELECT COUNT(id) from tbl_class_students WHERE class_id = s.id) AS students_count       
            
                FROM tbl_class AS s
                JOIN tbl_subject AS sbj ON sbj.id = s.subject_id
                JOIN tbl_instructor AS i ON s.instructor_id = i.id
                JOIN tbl_class_students AS cs ON s.id = cs.class_id
                where CURDATE() BETWEEN s.from_date AND s.to_date 
                AND cs.student_id = '".$userID."'";
        $sql1 = mysqli_query($conn, $query1);
        $name = array();

        while ($students = mysqli_fetch_assoc($sql1)) {

            $comment['classId'] = $students['id'];
            $comment['days'] = $students['days'];
            $comment['fromDate'] = $students['from_date'];
            $comment['toDate'] = $students['to_date'];
            $comment['fromTime'] = $students['from_time'];
            $comment['toTime'] = $students['to_time'];
            $comment['classroomNo'] = $students['classroom_no'];
            $comment['sbjName'] = $students['sbj_name'];
            $comment['sbjCode'] = $students['sbj_code'];
            $comment['instName'] = $students['inst_name'];
            $comment['academicNo'] = $students['acadimic_no'];
            $comment['stdId'] = $students['student_id'];
            $comment['studentsCount'] = $students['students_count'];
            array_push($name, $comment);
        }

        if (empty($name)){
            $result['err_no'] = 1;
            $result['err_msg'] = 'No data'.$userID;
            $response['result'] = $result;
            $data = array('registeredClasses'=> null);
        }
        else {
            $result['err_no'] = 0;
            $result['err_msg'] = 'Success';
            $response['result'] = $result;
            $data = array('registeredClasses'=> $name);
        }

//        $response['Data'] = $data;


    }
    else {
        // Handle missing userID in requestParams
        $result['err_no'] = 1;
        $result['err_msg'] = 'Field studentID is required';
        $response['result'] = $result;
        $data = array('registeredClasses'=> null);
    }

    $response['Data'] = $data;


    header( 'Content-Type: application/json; charset=utf-8' );
    echo $val= str_replace('\\/', '/', json_encode($response,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    die();


}

else if (isset($_GET['getClassReport'])){

    $requestParams = isset($_GET['requestParams']) ? urldecode($_GET['requestParams']) : '{}';

    // Decode the JSON into an associative array
    $params = json_decode($requestParams, true);

    // Check for JSON decoding errors
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['error' => 'Invalid JSON format in requestParams']);
        exit;
    }

    $userID = isset($params['studentID']) ? $params['studentID'] : null;
    $classID = isset($params['classID']) ? $params['classID'] : null;


    // Access parameters
    if ($userID!=null &&  $classID!=null) {

//        $userID = 2;
//        $classID = 11;
//        $classes_query = "
//                SELECT
//                    l.lec_code,
//                    l.lec_date,
//                    la.student_id,
//                    c.classroom_no,
//                    c.subject_id,
//                    (SELECT sbj_code FROM tbl_subject WHERE id = c.subject_id) sbj_code,
//                    (SELECT sbj_name FROM tbl_subject WHERE id = c.subject_id) sbj_name,
//                    s.student_id,
//                    s.student_acadimic_no,
//                    (SELECT std_name FROM tbl_student WHERE id = s.student_id) std_name,
//
//                    CASE   WHEN la.student_id IS NOT NULL THEN '1'   ELSE '0'  END AS present_flag
//                    FROM     tbl_class_students s
//                    JOIN     tbl_class c ON  c.id = s.class_id
//                    JOIN     tbl_lectures l ON  l.class_id = c.id
//                    LEFT JOIN    tbl_lecture_dtl la ON s.student_id = la.student_id
//                    AND l.lec_code = la.lec_code WHERE l.class_id  = '".$classID."' AND s.student_id = '".$userID."'";



        $classes_query = "
                  SELECT
                   l.lec_code,
                   l.lec_date,
                   c.classroom_no,
                   c.subject_id,
                   c.id as classId,
                   (SELECT sbj_code FROM tbl_subject WHERE id = c.subject_id) sbj_code,
                   (SELECT sbj_name FROM tbl_subject WHERE id = c.subject_id) sbj_name,
                   s.student_id,
                   s.student_acadimic_no,
                   (SELECT std_name FROM tbl_student WHERE id = s.student_id) std_name,
                   CASE
                    WHEN EXISTS (SELECT 1  FROM tbl_excuses ex  WHERE ex.student_id = s.student_id  AND ex.lec_code = l.lec_code)
                    THEN 1   ELSE 0 END AS has_excuse_flag,
                   CASE
                    WHEN EXISTS (SELECT 1  FROM tbl_excuses ex  WHERE ex.student_id = s.student_id  AND ex.lec_code = l.lec_code)
                    THEN (SELECT approve_flag  FROM tbl_excuses ex  WHERE ex.student_id = s.student_id  AND ex.lec_code = l.lec_code)  
                    ELSE '' END AS excuse_status,
                    CASE WHEN la.student_id IS NOT NULL THEN '1' ELSE 
                        (CASE
                        WHEN EXISTS (SELECT 1 FROM tbl_excuses ex WHERE ex.student_id = s.student_id AND ex.lec_code = l.lec_code AND ex.approve_flag=1)
                        THEN '2' ELSE '0' END) 
                    END AS present_flag                     
                    
                   FROM     tbl_class_students s
                   JOIN     tbl_class c ON  c.id = s.class_id
                   JOIN     tbl_lectures l ON  l.class_id = c.id
                   LEFT JOIN    tbl_lecture_dtl la ON s.student_id = la.student_id
                    AND l.lec_code = la.lec_code WHERE l.class_id  = '".$classID."' AND s.student_id = '".$userID."'";


        $sql_classes = mysqli_query($conn, $classes_query);
        $classes_array = array();

        while ($class = mysqli_fetch_assoc($sql_classes)) {
            $c_object['lecCode'] =       $class['lec_code'];
            $c_object['lecDate'] =          $class['lec_date'];
            $c_object['classroom'] =      $class['classroom_no'];
            $c_object['sbjCode'] =        $class['sbj_code'];
            $c_object['sbjName'] =      $class['sbj_name'];
            $c_object['studentId'] =        $class['student_id'];
            $c_object['academicNo']=    $class['student_acadimic_no'];
            $c_object['studentName'] =      $class['std_name'];
            $c_object['classId'] =      $class['classId'];
            $c_object['hasExcuseFlag'] =      $class['has_excuse_flag'];
            $c_object['excuseStatus'] =      $class['excuse_status'];
            $c_object['present_flag'] =      $class['present_flag'];
            array_push($classes_array, $c_object);
        }


        if (empty($classes_array) ){
            $result['err_no'] = 1;
            $result['err_msg'] = 'No data';
        }
        else {
            $result['err_no'] = 0;
            $result['err_msg'] = 'Success';
        }

        $data["myClassReport"]  =  $classes_array;


    }
    else {
        // Handle missing userID in requestParams
        $data["myClassReport"]  =  [];
        $result['err_no'] = 1;
        $result['err_msg'] = 'Field studentID and classID are required';

    }

    $response['Data'] = $data;
    $response['result'] = $result;


    header( 'Content-Type: application/json; charset=utf-8' );
    echo $val= str_replace('\\/', '/', json_encode($response,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    die();


}



?>




<?php

include '../include/connection.php';
include '../image/baseurl.php';

//if (isset($_POST['transferLectures'])) {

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
            if (!isset($mainObject['lectureItem'] )
//                ||
//                !isset($mainObject['lectureDtlList']) || !is_array($mainObject['lectureDtlList'])
            ) {

                $success = false;
                $result['err_no'] = 1;
                $result['err_msg'] = "Invalid main object structure: " . json_encode($mainObject);
                continue; // Skip to the next main object
            }

            $lecCode = $mainObject['lectureItem']['lecCode'];
            $lecInstructorId = $conn->real_escape_string($mainObject['lectureItem']['lecInstructorId']);
            $classId = (int) $conn->real_escape_string($mainObject['lectureItem']['classId']);
            $subjectCode = $conn->real_escape_string($mainObject['lectureItem']['subjectCode']);
            $subjectName = $conn->real_escape_string($mainObject['lectureItem']['subjectName']);
            $classRoomNo = $conn->real_escape_string($mainObject['lectureItem']['classRoomNo']);
            $lecDate = $conn->real_escape_string($mainObject['lectureItem']['lecDate']);
            $dayName = $conn->real_escape_string($mainObject['lectureItem']['dayName']);


            $sqlMain = "INSERT IGNORE INTO tbl_lectures (id, lec_code, class_id, instructor_id, sbj_code, classroom_no, lec_date, day_name, post_date_time) 
                    VALUES (NULL,'$lecCode','$classId','$lecInstructorId','$subjectCode','$classRoomNo','$lecDate','$dayName', current_timestamp());";
            if ($conn->query($sqlMain) !== TRUE) {
//                $success = false;
                $result['err_no'] = 1;
                $result['err_msg'] = "Error inserting into main table: " . $conn->error."  , query" .$sqlMain;
            }


            foreach ($mainObject['lectureDtlList'] as $subObject) {
                // Validate sub object structure
                if (!isset($subObject['lecCode']) || !isset($subObject['studentId'])) {
                    $success = false;
                    error_log("Invalid sub object structure: " . json_encode($subObject)); // Log the error
                    continue; // Skip to the next sub object
                }

                $lecCode = $conn->real_escape_string($subObject['lecCode']);
                $lecInstructorId = $conn->real_escape_string($subObject['lecInstructorId']);
                $classId = (int) $conn->real_escape_string($mainObject['lectureItem']['classId']);
                $studentAcademicNo = $conn->real_escape_string($subObject['studentAcademicNo']);
                $studentId = $conn->real_escape_string($subObject['studentId']);
                $date = $conn->real_escape_string($subObject['date']);

                // Insert into sub table, linking to the main record
                $sqlSub = "INSERT IGNORE INTO tbl_lecture_dtl (id, lec_code, class_id, inst_id, student_id, student_academic_no, attendance_date)
                        VALUES (NULL ,'$lecCode','$classId','$lecInstructorId','$studentId','$studentAcademicNo','$date')";
                if ($conn->query($sqlSub) !== TRUE) {
                    $success = false;
                    $result['err_no'] = 1;
                    $result['err_msg'] = "Error inserting into sub table: " . $conn->error."  , query : " .$sqlSub;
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



header( 'Content-Type: application/json; charset=utf-8' );
echo json_encode($response);



//}



?>
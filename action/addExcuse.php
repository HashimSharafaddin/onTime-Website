<?php


include '../include/connection.php';
include '../image/baseurl.php';


    define('excuses_image', $image_path);

    $student_id = $_POST['student_id'];
    $class_id = $_POST['class_id'];
    $lec_id = $_POST['lec_id'];
    $lec_code = $_POST['lec_code'];
    $title = $_POST['title'];
    $body = $_POST['body'];
    $photo = $_FILES['photo']['name'];
    $tmp = $_FILES['photo']['tmp_name'];

    $success = true; // Flag to track overall success



    if (!empty($student_id) && !empty($class_id) && !empty($lec_code) && !empty($title) && !empty($photo)) {

        move_uploaded_file($tmp, '../image/excusesImages/'.$photo);
        $code = $student_id . "_" . $class_id . "_" . $lec_code;
        $crt_date = date("Y-m-d h:i:s");

        $insert_query = "INSERT INTO tbl_excuses
            (id, code, student_id, class_id, lec_id, lec_code, title, body, create_date, img_name, academic_no)
             VALUES
            (null ,'".$code."', '".$student_id."', '".$class_id."',  (SELECT id from tbl_lectures WHERE lec_code = '".$lec_code."') ,
             '".$lec_code."', '".$title."', '".$body."',
                 '".$crt_date."', '".$photo."', (SELECT acadimic_no from tbl_student WHERE id = '".$student_id."')  )";


//        $sql_insert_excuse = mysqli_query($conn, $insert_query);

        if ($conn->query($insert_query) !== True) {
            $success = false;
            $result['err_no'] = 1;
            $result['err_msg'] = "Error inserting into sub table: " . $conn->error;
        }

        if ($success){
            $result['err_no'] = 0;
            $result['err_msg'] =  "Success";
        }
    }
    else {
        // Handle missing userID in requestParams
        $data[""]  =  [];
        $result['err_no'] = 1;
        $result['err_msg'] = 'Field studentID and classID are required';

    }

    $response['Data'] = $data;
    $response['result'] = $result;


    header( 'Content-Type: application/json; charset=utf-8' );
    echo $val= str_replace('\\/', '/', json_encode($response,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    die();



?>

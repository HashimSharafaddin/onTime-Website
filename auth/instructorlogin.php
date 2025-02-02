<?php
	include '../include/connection.php';
	include '../image/baseurl.php';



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

    // Extract email and password from the JSON data
    $email = isset($data['email']) ? $data['email'] : '';
    $password = isset($data['password']) ? $data['password'] : '';


    $query = "SELECT * FROM tbl_instructor WHERE email = '$email' AND password = '$password'";
	$check = mysqli_fetch_array(mysqli_query($conn, $query));
	$getData = mysqli_fetch_assoc(mysqli_query($conn, $query));


    if (isset($check)) {
        responseLogin($getData, 200);
    }
    else {
        responseLogin($getData, 400);
    }


    mysqli_close($conn);

    function responseLogin($getData, $resp){
        if (empty($getData)){
            $result['err_no'] = 1;
            $result['err_msg'] = 'No data';
            $response['result'] = $result;
            $data['instructorUser'] = null;
        }
        else {
            $result['err_no'] = 0;
            $result['err_msg'] = 'Success';
            $response['result'] = $result;
            $data['instructorUser'] = getUser($getData);
        }
        $response['Data'] = $data;

        header( 'Content-Type: application/json; charset=utf-8' );
        echo json_encode($response);
    }



    function getUser($data){
        $userData['id'] = $data['id'] ;
        $userData['name'] = $data['inst_name'] ;
        $userData['email'] = $data['email'];
        return $userData;
    }

?>
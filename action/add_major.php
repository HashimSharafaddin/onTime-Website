<?php

    include '../include/connection.php';
    include '../image/baseurl.php';

    if (isset($_POST['submit'])) {
         
        $name = addslashes($_POST['name']);
        $college = $_POST['college'];
        $code = $_POST['m_code'];
        $user = $_SESSION['id'];

        $insert = "INSERT INTO tbl_major (m_name, code, college_id, created_user) VALUES ('".$name."', '".$code."', '".$college."', '".$user."')";
        $result = mysqli_query($conn, $insert);

        ?>
            <script>
                window.location = '../majorslist.php';
            </script>
        <?php

    }
?>
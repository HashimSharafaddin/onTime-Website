<?php include 'include/header.php';?>
<?php //include 'include/connection.php';?>
<?php include 'design/side_nav.php';?>




<body>


<?php

include 'include/connection.php';

$instructor_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT (SELECT COUNT(id) from tbl_instructor) AS inst_count"));
$students_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT (SELECT COUNT(id) from tbl_student) AS std_count"));
$colleges_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT (SELECT COUNT(id) from tbl_college) AS clg_count"));
$majors_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT (SELECT COUNT(id) from tbl_major) AS major_count"));
$class_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT (SELECT COUNT(id) from tbl_class) AS class_count"));
$subject_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT (SELECT COUNT(id) from tbl_subject) AS sbj_count"));


?>


	<div class="dashboard">

	<div class="mcontainer">
    <h1 style="font-size: 32px; 
           font-weight: bold; 
           text-align: center; 
           color: #2c3e50; 
           margin: 30px 0 40px 0; 
           text-transform: uppercase;
           letter-spacing: 2px;
           padding-bottom: 20px;
           border-bottom: 3px solid #1891d1;">
    <i class="fa fa-university"></i> Web Portal for College & Management
</h1>

        <div class="overview" >
            <div class="title">
                <ion-icon name="speedometer"></ion-icon>
                <span class="text">Dashboard</span>
            </div>

            <div class="boxes">



                <div class="box box3">
                    <ion-icon name="business-outline"></ion-icon>
                    <span class="text">Colleges</span>
                    <span class="number"><?php echo $colleges_count['clg_count'] ?></span>
                </div>


                <div class="box box2">
                    <ion-icon name="school-outline"></ion-icon>
                    <span class="text">Majors</span>
                    <span class="number"><?php echo $majors_count['major_count'] ?></span>
                </div>



                <div class="box box4">
                    <ion-icon name="book-outline"></ion-icon>
                    <span class="text">Subjects</span>
                    <span class="number"><?php echo $subject_count['sbj_count'] ?></span>
                </div>




            </div>

            <div class="boxes">



                <div class="box box1">
                    <ion-icon name="chatbubbles-outline"></ion-icon>
                    <span class="text">Classes</span>
                    <span class="number"><?php echo $class_count['class_count'] ?></span>
                </div>




                <div class="box box2">
                    <ion-icon name="people-outline"></ion-icon>
                    <span class="text">Instructors</span>
                    <span class="number"><?php echo $instructor_count['inst_count'] ?></span>
                </div>



                <div class="box box3">
                    <ion-icon name="people-outline"></ion-icon>
                    <span class="text">Students</span>
                    <span class="number"><?php echo $students_count['std_count'] ?></span>
                </div>




            </div>


        </div>

    </div>




</div>


</div>
<?php include 'include/footer.php';?>
</body>
</html>
<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<body>
	<div class="container col-lg-11">
	<div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
        <?php include 'include/child-tab.php';?>

    		<div class="tab-content" id="myTabContent">
			<div role="tabpanel">


				<div class="card">
					<div class="card-header">
						<h4>Student of class</h4>
					</div>
					<div class="card-body">



                        <?php
                        $id = $_GET['id'];
                        $query = "SELECT s.*, sbj.id AS sbj_id, sbj_name, sbj_code, inst_name ,(SELECT COUNT(id) FROM tbl_class_students WHERE class_id = s.id) AS students_count 
                                                                            FROM tbl_class AS s 
                                                                            JOIN tbl_subject AS sbj ON sbj.id = s.subject_id 
                                                                            JOIN tbl_instructor AS i ON s.instructor_id = i.id   WHERE s.id = '".$id."'";


                        $ms = mysqli_query($conn, $query);
                        $result = mysqli_fetch_assoc($ms);


                        if (isset($_GET['id_std']) && isset($_GET['id'])) {
                            $student = $_GET['id_std'];
                            $id = $_GET['id'];

                            $query = "DELETE FROM tbl_class_students WHERE class_id = '".$id."' AND student_id = '".$student."'";


                            mysqli_query($conn, $query);

                            ?>
                            <script type="text/javascript">window.location = 'class.php';</script>
                            <?php
                        }



                        ?>



                        <form class="form" style="padding-right: 20%;padding-left: 20%;" role="form" method="post" enctype="multipart/form-data">


                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">Subject name</label>
								<div class="col-lg-9">
									<input class="form-control" name="name"  value="<?php echo $result['sbj_name'];?>" disabled>
								</div>
							</div>

                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">Instructor</label>
								<div class="col-lg-9">
									<input class="form-control" name="inst_name"  value="<?php echo $result['inst_name'];?>" disabled>
								</div>
							</div>


                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">Days</label>
								<div class="col-lg-9">
									<input class="form-control" name="days"  value="<?php echo $result['days'];?>" disabled>
								</div>
							</div>



                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">Time</label>
								<div class="col-lg-9">
									<input class="form-control" name="time"  value="<?php echo $result['from_time'] ?> - <?php echo $result['to_time'] ?>" disabled>
								</div>
							</div>





                            <h3 style="margin-top: 30px; margin-bottom: 20px">Students</h3>

                            <?php
                            $id = $_GET['id'];
                            $employee = mysqli_query($conn, "SELECT s.*, sbj_name, sbj_code, inst_name , student_id,  st.std_name , st.acadimic_no
                                                                            FROM tbl_class AS s 
                                                                            JOIN tbl_subject AS sbj ON sbj.id = s.subject_id 
                                                                            JOIN tbl_instructor AS i ON s.instructor_id = i.id 
                                                                            JOIN tbl_class_students AS cs ON s.id = cs.class_id 
                                                                            JOIN tbl_student AS st ON st.id = cs.student_id WHERE s.id = '".$id."'");


                            while($row = mysqli_fetch_array($employee))
                            { ?>
                                <tr style="margin-top: 20px">
                                    <td><?php echo $row['std_name'] ?> (<?php echo $row['acadimic_no'] ?>)</td>
                                    <td>
                                        <a href="?id_std=<?php echo $row['student_id'];?> & id = <?php echo $row['id'];?>" class="btn btn-danger" style="margin: 10px;"
                                           onclick="return confirm('Are you sure you want to remove student from class?')"><i class="fa fa-trash"></i></a>

                                    </td>
                                </tr> <br style="margin-top: 20px"/>
                            <?php }
                            ?>





                        </form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php //include 'include/footer.php';?>
</body>
</html>
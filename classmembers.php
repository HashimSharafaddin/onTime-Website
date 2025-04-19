<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<?php
$students_query = "SELECT * FROM (
            SELECT
                s.student_id,
                s.student_acadimic_no,
                s.is_active_flag,
                st.std_name AS student_name,
                c.id AS class_id,
                c.subject_id,
                SUM(CASE
                    WHEN la.student_id IS NOT NULL THEN 1
                    WHEN EXISTS (
                        SELECT 1
                        FROM tbl_excuses ex
                        WHERE ex.student_id = s.student_id
                          AND ex.lec_code = l.lec_code
                          AND ex.approve_flag = 1
                    ) THEN 0
                    ELSE 0
                END) AS present_count,
                SUM(CASE
                    WHEN la.student_id IS NULL AND NOT EXISTS (
                        SELECT 1
                        FROM tbl_excuses ex WHERE ex.student_id = s.student_id  AND ex.lec_code = l.lec_code  AND ex.approve_flag = 1
                    ) THEN 
                    (CASE
                    WHEN l.class_id IS NULL THEN 0 ELSE 1 END )
                    -- 1
                    ELSE 0
                END) AS absent_count,
                SUM(CASE
                    WHEN EXISTS (
                        SELECT 1
                        FROM tbl_excuses ex
                        WHERE ex.student_id = s.student_id
                          AND ex.lec_code = l.lec_code
                          AND ex.approve_flag = 1
                    ) THEN 1
                    ELSE 0
                END) AS excuse_count
            FROM tbl_class_students s
            JOIN tbl_class c ON c.id = s.class_id
            LEFT JOIN tbl_lectures l ON l.class_id = c.id
            JOIN tbl_student st ON st.id = s.student_id
            LEFT JOIN tbl_lecture_dtl la ON la.student_id = s.student_id AND la.lec_code = l.lec_code
            GROUP BY
                s.student_id,
                s.student_acadimic_no,
                st.std_name,
                c.id,
                c.subject_id
        ) AS sub ";
?>

<body>
	<div class="container col-lg-11">
	<div class="mx-auto col-sm-19 main-section" id="myTab" role="tablist">
        <?php include 'include/child-tab.php';?>

    		<div class="tab-content" id="myTabContent">
			<div role="tabpanel">


				<div class="card">
                    <div class="card-header">
                        <div class="row" style="justify-content: space-between; padding: 20px">
                            <h4>Student of class</h4>
                            <button
                                    onclick="window.location.href='addstudentclass.php?id=<?php echo $_GET['id'];?>'"
                                    class="btn btn-primary"
                            >Add Student to Class

                                <i class="fa fa-user-plus"  style="margin-left : 10px;"></i>

                            </button>
                        </div>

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


                        if (isset($_GET['std_id']) && isset($_GET['id'])) {
                            $student = $_GET['std_id'];
                            $id = $_GET['id'];

                            $query = "DELETE FROM tbl_class_students WHERE class_id = '".$id."' AND student_id = '".$student."'";


                        if (mysqli_query($conn, $query)) {
                            ?>
                            <script type="text/javascript">window.location = 'classes.php';</script>

                        <?php
                        }
                        else {
                            echo "Error deleting record: " . mysqli_error($conn);
                        }

                        ?>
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


                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">Number of Lectures</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="lec_count" value="<?php echo $result['lecture_count'];?>" disabled>
                                </div>
                            </div>




                            <!--                            <div class="form-group row">-->
<!--                                -->
<!--                                <div class="form-group row">-->
<!--                                    <label class="col-lg-3 col-form-label form-control-label">Time</label>-->
<!--                                    <div class="col-lg-9">-->
<!--                                        <input class="form-control" name="time"  value="--><?php //echo $result['from_time'] ?><!-- - --><?php //echo $result['to_time'] ?><!--" disabled>-->
<!--                                    </div>-->
<!--                                </div>-->
<!---->
<!---->
<!--                                <div class="form-group row">-->
<!--                                    <label class="col-lg-3 col-form-label form-control-label">Time</label>-->
<!--                                    <div class="col-lg-9">-->
<!--                                        <input class="form-control" name="time"  value="--><?php //echo $result['from_time'] ?><!-- - --><?php //echo $result['to_time'] ?><!--" disabled>-->
<!--                                    </div>-->
<!--                                </div>-->
<!---->
<!---->
<!--                            </div>-->
<!---->
<!---->


<!--                            <h3 style="margin-top: 30px; margin-bottom: 20px">Students ( --><?php //echo $result['students_count'];?><!-- )</h3>-->
                            <h3 style="margin-top: 30px; margin-bottom: 20px">Students</h3>

                            <div >
                                <div class="table-responsive">
                                    <table id="userList"
                                           class="table table-bordered table-hover table-striped"
                                    >
                                        <thead class="thead-light">
                                        <tr>
                                            <th scope="col">Name</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Presents</th>
                                            <th scope="col">Absents</th>
                                            <th scope="col">Excuses</th>
                                            <th scope="col">Actions</th>

                                        </tr>
                                        </thead>
                                        <tbody>


                                        <?php

                                        $id = $_GET['id'];
                                        $students_query = $students_query . " WHERE class_id = '" .$id. "'";
                                        $query_res = mysqli_query($conn, $students_query);
                                        while($row = mysqli_fetch_array($query_res))
                                        { ?>

                                            <tr>

                                                <td><?php echo  "  " .$row['student_name']. " (".$row['student_acadimic_no']. ")" ?></td>
<!--                                                <td>--><?php //echo $row['student_acadimic_no'] ?><!--</td>-->


                                                <td>
                                                    <?php
                                                    if($row['is_active_flag']=="1"){?>
                                                        <span class="badge badge-success-lighten" style="color: #0acf97; background-color: rgba(10,207,151,.18);">Active</span>
                                                    <?php }

                                                    else if($row['is_active_flag'] =="0"){?>
                                                        <span class="badge badge-dark-lighten" style="color: red; background-color: rgba(49,58,70,.18);">Not active</span>
                                                    <?php }

                                                    ?>
                                                </td>


                                                <td><?php echo $row['present_count'] ?></td>
                                                <td><?php echo $row['absent_count'] ?></td>
                                                <td><?php echo $row['excuse_count'] ?></td>
                                                <td>
                                                    <a href="?std_id=<?php echo $row['student_id'];?> &id= <?php echo $_GET['id'];?>" class="btn btn-danger" style="margin-left: 10px;margin-right: 10px;"
                                                       onclick="return confirm('Are you sure you want to remove the student From class?')"><i class="fa fa-trash" title="Delete"></i></a>

                                                    <a href="studentreport.php?id=<?php echo $row['student_id'];?>" class="btn btn-primary" style="margin-left: 10px;margin-right: 10px;"><i class="fa fa-file"></i></a>


                                                </td>
                                            </tr>
                                        <?php }
                                        ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>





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
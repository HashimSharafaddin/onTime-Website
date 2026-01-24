<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<?php include 'utils/query.php';?>
<?php include 'include/security.php';?>
<?php include 'include/db_helper.php';?>

<body>
	<div class="container col-lg-11">
	<div class="mx-auto col-sm-19 main-section" id="myTab" role="tablist">
        <?php include 'include/child-tab.php';?>

    		<div class="tab-content" id="myTabContent">
			<div role="tabpanel">


				<div class="card">
                    <div class="card-header">
                        <div class="row" style="justify-content: space-between; padding: 20px">
                            <h4><i class="fa fa-users"></i> Students of Class</h4>
                            <div>
                                <button
                                        onclick="window.location.href='addstudentclass.php?id=<?php echo isset($_GET['id']) ? sanitizeInt($_GET['id']) : '';?>'"
                                        class="btn btn-primary"
                                ><i class="fa fa-user-plus"></i> Add Student to Class</button>
                            </div>
                        </div>

                    </div>

					<div class="card-body">



                        <?php
                        $id = isset($_GET['id']) ? sanitizeInt($_GET['id']) : 0;
                        if(!$id) {
                            header("Location: classes.php");
                            exit;
                        }
                        
                        $query = "SELECT s.*, sbj.id AS sbj_id, sbj_name, sbj_code, inst_name ,(SELECT COUNT(id) FROM tbl_class_students WHERE class_id = s.id) AS students_count 
                                                                            FROM tbl_class AS s 
                                                                            JOIN tbl_subject AS sbj ON sbj.id = s.subject_id 
                                                                            JOIN tbl_instructor AS i ON s.instructor_id = i.id   WHERE s.id = ?";

                        $result = dbFetchOne($conn, $query, array($id));
                        
                        if(!$result) {
                            header("Location: classes.php");
                            exit;
                        }

                        if (isset($_GET['std_id']) && isset($_GET['id'])) {
                            $student = sanitizeInt($_GET['std_id']);
                            $id = sanitizeInt($_GET['id']);

                            $deleteQuery = "DELETE FROM tbl_class_students WHERE class_id = ? AND student_id = ?";
                            
                            if (dbExecute($conn, $deleteQuery, array($id, $student))) {
                                ?>
                                <script type="text/javascript">window.location = 'classmembers.php?id=<?php echo $id;?>';</script>
                                <?php
                            }
                            else {
                                echo "<div class='alert alert-danger'>Error deleting record.</div>";
                            }
                        }
                        ?>


                        <form class="form" style="padding-right: 20%;padding-left: 20%;" role="form" method="post" enctype="multipart/form-data">


                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-book"></i> Subject Name
								</label>
								<div class="col-lg-9">
									<input class="form-control" name="name"  value="<?php echo htmlspecialchars($result['sbj_name']);?>" disabled>
								</div>
							</div>

                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-chalkboard-teacher"></i> Instructor
								</label>
								<div class="col-lg-9">
									<input class="form-control" name="inst_name"  value="<?php echo htmlspecialchars($result['inst_name']);?>" disabled>
								</div>
							</div>

                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-calendar-week"></i> Days
								</label>
								<div class="col-lg-9">
									<input class="form-control" name="days"  value="<?php echo htmlspecialchars($result['days']);?>" disabled>
								</div>
							</div>

                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-clock"></i> Time
								</label>
								<div class="col-lg-9">
									<input class="form-control" name="time"  value="<?php echo htmlspecialchars($result['from_time']); ?> - <?php echo htmlspecialchars($result['to_time']); ?>" disabled>
								</div>
							</div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-list-ol"></i> Number of Lectures
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="lec_count" value="<?php echo htmlspecialchars($result['lecture_count']);?>" disabled>
                                </div>
                            </div>



                            <h3 style="margin-top: 30px; margin-bottom: 20px">Students</h3>

                            <div >
                                <div class="table-responsive">
                                    <table id="userList" class="table table-bordered table-hover table-striped">
                                        <thead class="thead-light">
                                        <tr>
                                            <th scope="col"><i class="fa fa-user"></i> Name</th>
                                            <th scope="col"><i class="fa fa-info-circle"></i> Status</th>
                                            <th scope="col"><i class="fa fa-check-circle"></i> Presents</th>
                                            <th scope="col"><i class="fa fa-times-circle"></i> Absents</th>
                                            <th scope="col"><i class="fa fa-file-text"></i> Excuses</th>
                                            <th scope="col"><i class="fa fa-percent"></i> Attendance %</th>
                                            <th scope="col"><i class="fa fa-cog"></i> Actions</th>

                                        </tr>
                                        </thead>
                                        <tbody>

                                        <?php
                                        $id = sanitizeInt($_GET['id']);
                                        $students_query = $class_students_query . " WHERE class_id = ?";
                                        
                                        // Since we're using a complex query from query.php, we'll need to modify it
                                        // For now, let's use a direct query with prepared statements
                                        $studentsQuery = "
                                            SELECT
                s.student_id,
                s.student_acadimic_no,
                s.is_active_flag,
                st.std_name AS student_name,
                c.id AS class_id,
                c.subject_id,
                COALESCE(SUM(CASE
                    WHEN la.student_id IS NOT NULL THEN 1
                    WHEN EXISTS (
                        SELECT 1
                        FROM tbl_excuses ex
                        WHERE ex.student_id = s.student_id
                          AND ex.lec_code = l.lec_code
                          AND ex.approve_flag = 1
                    ) THEN 0
                    ELSE 0
                END), 0) AS present_count,
                COALESCE(SUM(CASE
                    WHEN la.student_id IS NULL AND NOT EXISTS (
                        SELECT 1
                        FROM tbl_excuses ex WHERE ex.student_id = s.student_id  AND ex.lec_code = l.lec_code  AND ex.approve_flag = 1
                    ) THEN 
                    (CASE
                    WHEN l.class_id IS NULL THEN 0 ELSE 1 END )
                    ELSE 0
                END), 0) AS absent_count,
                COALESCE(SUM(CASE
                    WHEN EXISTS (
                        SELECT 1
                        FROM tbl_excuses ex
                        WHERE ex.student_id = s.student_id
                          AND ex.lec_code = l.lec_code
                          AND ex.approve_flag = 1
                    ) THEN 1
                    ELSE 0
                END), 0) AS excuse_count
            FROM tbl_class_students s
            JOIN tbl_class c ON c.id = s.class_id
            LEFT JOIN tbl_lectures l ON l.class_id = c.id
            JOIN tbl_student st ON st.id = s.student_id
            LEFT JOIN tbl_lecture_dtl la ON la.student_id = s.student_id AND la.lec_code = l.lec_code
            WHERE s.class_id = ?
            GROUP BY
                s.student_id,
                s.student_acadimic_no,
                st.std_name,
                c.id,
                c.subject_id,
                s.is_active_flag
            ORDER BY st.std_name";
                                        
                                        $students = dbFetchAll($conn, $studentsQuery, array($id));
                                        
                                        foreach($students as $row) {
                                            $totalLectures = (int)$result['lecture_count'];
                                            $presentCount = (int)$row['present_count'];
                                            $absentCount = (int)$row['absent_count'];
                                            $excuseCount = (int)$row['excuse_count'];
                                            
                                            // Calculate percentages
                                            $present_perc = $totalLectures > 0 ? round(($presentCount / $totalLectures) * 100, 2) : 0;
                                            $absent_perc = $totalLectures > 0 ? round(($absentCount / $totalLectures) * 100, 2) : 0;
                                            $excuse_perc = $totalLectures > 0 ? round(($excuseCount / $totalLectures) * 100, 2) : 0;
                                            
                                            // Calculate overall attendance percentage
                                            $attendance_perc = $totalLectures > 0 ? round(($presentCount / $totalLectures) * 100, 2) : 0;
                                            
                                            // Determine status color
                                            $attendanceColor = '#0acf97'; // Green
                                            if ($attendance_perc < 50) {
                                                $attendanceColor = '#f44336'; // Red
                                            } elseif ($attendance_perc < 75) {
                                                $attendanceColor = '#ff9800'; // Orange
                                            }
                                            ?>
                                            <tr>
                                                <td><i class="fa fa-user"></i> <?php echo htmlspecialchars($row['student_name']); ?> (<?php echo htmlspecialchars($row['student_acadimic_no']); ?>)</td>
                                                <td>
                                                    <?php
                                                    if($row['is_active_flag']=="1"){?>
                                                        <span class="badge badge-success-lighten" style="color: #0acf97; background-color: rgba(10,207,151,.18);"><i class="fa fa-check"></i> Active</span>
                                                    <?php }
                                                    else if($row['is_active_flag'] =="0"){?>
                                                        <span class="badge badge-dark-lighten" style="color: red; background-color: rgba(49,58,70,.18);"><i class="fa fa-times"></i> Not active</span>
                                                    <?php }
                                                    ?>
                                                </td>
                                                <td><span class="badge badge-success" style="background-color: #4caf50;"><?php echo $presentCount; ?> (<?php echo $present_perc; ?>%)</span></td>
                                                <td><span class="badge badge-danger" style="background-color: #f44336;"><?php echo $absentCount; ?> (<?php echo $absent_perc; ?>%)</span></td>
                                                <td><span class="badge badge-warning" style="background-color: #ff9800;"><?php echo $excuseCount; ?> (<?php echo $excuse_perc; ?>%)</span></td>
                                                <td>
                                                    <span class="badge" style="background-color: <?php echo $attendanceColor; ?>; color: white; font-weight: bold;">
                                                        <i class="fa fa-percent"></i> <?php echo $attendance_perc; ?>%
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="?std_id=<?php echo $row['student_id'];?>&id=<?php echo $id;?>" 
                                                       class="btn btn-danger btn-sm" 
                                                       onclick="return confirm('Are you sure you want to remove the student from class?')"
                                                       title="Remove Student">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                    <a href="studentreport.php?id=<?php echo $row['student_id'];?>" 
                                                       class="btn btn-primary btn-sm"
                                                       title="View Report">
                                                        <i class="fa fa-file"></i>
                                                    </a>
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
<?php include 'include/footer.php';?>
</body>
</html>
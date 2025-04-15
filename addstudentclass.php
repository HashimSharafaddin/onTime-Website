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
						<h4>Add Student to class</h4>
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


                        if (isset($_POST['submit'])) {

                            $student = $_POST['students'];

                            if (isset($_GET['id']) && !empty($_GET['id'])) { // update
                                $id = $_GET['id'];
//
//                                $query = "INSERT INTO tbl_class_students (class_id, student_id, student_acadimic_no )
//                                        VALUES ('".$id."', '".$student."', (SELECT acadimic_no from tbl_student WHERE id = '".$student."'))";


                                $query = "INSERT INTO tbl_class_students (class_id, student_id, student_acadimic_no)
                                            SELECT '$id', '$student', (SELECT acadimic_no FROM tbl_student WHERE id = '$student')
                                            FROM DUAL
                                            WHERE NOT EXISTS (
                                                SELECT 1 FROM tbl_class_students
                                                WHERE class_id = '$id' AND student_id = '$student'
                                            )
                                        ";

                            }

                            mysqli_query($conn, $query);
                            ?>
                            <script type="text/javascript">window.location = 'classes.php';</script>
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




                            <?php
                            $id = isset($_GET['id']) ? $_GET['id'] : null;
                            $college_required = $id ? '' : 'required';
                            ?>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">Major</label>
                                <div class="col-lg-9">
                                    <?php
                                    include 'include/connection.php';
                                    $cat_que = "SELECT * FROM tbl_major";
                                    $cat_sel = mysqli_query($conn, $cat_que);
                                    $selectedCollegeId = isset($result['major_id']) ? $result['major_id'] : null;
                                    ?>
                                    <select name="college" id="collegeSelect" class="form-control"

                                    <?php echo $college_required; ?>
                                    <!--                                            required-->

                                    >
                                    <option value="">Select a Major</option>
                                    <?php while ($data = mysqli_fetch_assoc($cat_sel)) { ?>
                                        <option value="<?php echo $data['id']; ?>"
                                            <?php echo $data['id'] == $selectedCollegeId ? 'selected' : ''; ?>
                                        >
                                            <?php echo $data['m_name']; ?>
                                        </option>
                                    <?php } ?>
                                    </select>
                                </div>
                            </div>



                            <!---->
                            <div class="form-group row" >
                                <label class="col-lg-3 col-form-label form-control-label">Student</label>
                                <div class="col-lg-9">
                                    <select name="students" id="studentSelect" class="form-control"
                                    <?php echo $college_required; ?>
                                    >
                                    <option value="">Select a Student</option>
                                    </select>
                                </div>
                            </div>


                            <script>

                                document.getElementById('collegeSelect').addEventListener('change', function () {
                                    const collegeId = this.value;
                                    const majorSelect = document.getElementById('studentSelect');

                                    if (collegeId) {
                                        fetch(`get_students_by_major.php?m_id=${collegeId}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                // Clear current options
                                                majorSelect.innerHTML = '<option value="">Select a student</option>';

                                                // Populate new options
                                                data.forEach(students => {
                                                    const option = document.createElement('option');
                                                    option.value = students.id;
                                                    option.textContent = students.std_name;
                                                    majorSelect.appendChild(option);
                                                });
                                            })
                                            .catch(error => {
                                                console.error('Error fetching majors:', error);
                                            });
                                    } else {
                                        // Clear the majors if no college is selected
                                        majorSelect.innerHTML = '<option value="">Select a Major</option>';
                                    }
                                });
                            </script>


                            <div class="form-group row">
								<div class="col-lg-12 text-center">
									<input type="submit" name="submit" class="btn btn-primary" value="Save">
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
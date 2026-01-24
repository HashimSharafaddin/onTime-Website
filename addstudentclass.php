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
						<h4><i class="fa fa-user-plus"></i> Add Student to Class</h4>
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

//                                IGNORE
                                $query = "INSERT  INTO tbl_class_students (class_id, student_id, student_acadimic_no)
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



                        <form class="form" style="padding: 20px 15%;" role="form" method="post" enctype="multipart/form-data">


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




                            <?php
                            $id = isset($_GET['id']) ? $_GET['id'] : null;
                            $college_required = $id ? '' : 'required';
                            ?>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-graduation-cap"></i> Major
								</label>
                                <div class="col-lg-9">
                                    <?php
                                    include 'include/connection.php';
                                    $cat_que = "SELECT * FROM tbl_major";
                                    $cat_sel = mysqli_query($conn, $cat_que);
                                    $selectedCollegeId = isset($result['major_id']) ? $result['major_id'] : null;
                                    ?>
                                    <select name="college" id="collegeSelect" class="form-control select2-search"
                                    <?php echo $college_required; ?>
                                    >
                                    <option value="">Select a Major</option>
                                    <?php while ($data = mysqli_fetch_assoc($cat_sel)) { ?>
                                        <option value="<?php echo $data['id']; ?>"
                                            <?php echo $data['id'] == $selectedCollegeId ? 'selected' : ''; ?>
                                        >
                                            <?php echo htmlspecialchars($data['m_name']); ?> (<?php echo htmlspecialchars($data['code']); ?>)
                                        </option>
                                    <?php } ?>
                                    </select>
                                </div>
                            </div>





                            <!---->
                            <div class="form-group row" >
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-user"></i> Student
								</label>
                                <div class="col-lg-9">
                                    <select name="students" id="studentSelect" class="form-control select2-search"
                                    <?php echo $college_required; ?>
                                    >
                                    <option value="">Select a Student</option>
                                    </select>
                                </div>
                            </div>


                            <script>
                                $(document).ready(function() {
                                    // Initialize Select2 on major and student selects
                                    $('#collegeSelect, #studentSelect').select2({
                                        theme: 'bootstrap-5',
                                        width: '100%',
                                        placeholder: function() {
                                            return $(this).find('option[value=""]').text() || 'Select an option';
                                        },
                                        allowClear: true
                                    });

                                    // Handle major change
                                    $('#collegeSelect').on('change', function () {
                                        const majorId = $(this).val();
                                        const studentSelect = $('#studentSelect');
                                        
                                        if (majorId) {
                                            fetch(`get_students_by_major.php?m_id=${majorId}`)
                                                .then(response => response.json())
                                                .then(data => {
                                                    studentSelect.empty();
                                                    studentSelect.append('<option value="">Select a Student</option>');
                                                    
                                                    data.forEach(student => {
                                                        const option = new Option(
                                                            student.std_name + ' (' + student.acadimic_no + ')',
                                                            student.id,
                                                            false,
                                                            false
                                                        );
                                                        studentSelect.append(option);
                                                    });
                                                    
                                                    studentSelect.trigger('change');
                                                })
                                                .catch(error => {
                                                    console.error('Error fetching students:', error);
                                                });
                                        } else {
                                            studentSelect.empty();
                                            studentSelect.append('<option value="">Select a Student</option>');
                                            studentSelect.trigger('change');
                                        }
                                    });
                                });
                            </script>


                            <div class="form-group row">
								<div class="col-lg-12 text-center" style="margin-top: 30px;">
									<button type="submit" name="submit" class="btn btn-primary">
										<i class="fa fa-save"></i> Add Student to Class
									</button>
									<a href="classmembers.php?id=<?php echo isset($_GET['id']) ? $_GET['id'] : '';?>" class="btn btn-secondary" style="margin-left: 10px;">
										<i class="fa fa-times"></i> Cancel
									</a>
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
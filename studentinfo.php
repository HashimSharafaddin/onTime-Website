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
						<h4><i class="fa fa-user"></i> Student Information</h4>
					</div>

                    <div class="card-body">


                        <?php
                        $id = $_GET['id'];
                        $query = "SELECT * FROM tbl_student WHERE id = '".$id."'";
                        $ms = mysqli_query($conn, $query);
                        $result = mysqli_fetch_assoc($ms);

                        if (isset($_POST['submit'])) {

                            $name = $_POST['name'];
                            $college = $_POST['college'];
                            $emp_no = $_POST['acadimic_no'];
                            $major = $_POST['major'];
                            $password = $_POST['password'];
                            $user = $_SESSION['id'];

                            if (isset($_GET['id']) && !empty($_GET['id'])) { // update
                                $id = $_GET['id'];
                                $query = "UPDATE tbl_student SET std_name = '".$name."', acadimic_no = '".$emp_no."' WHERE id = '".$id."'";
                            }
                            else {// add new
                                $query = "INSERT INTO tbl_student (std_name, acadimic_no,  password, college_id,  major_id, created_user ) 
                                        VALUES ('".$name."', '".$emp_no."', '".$password."','".$college."', '".$major."', '".$user."')";
                            }

                            mysqli_query($conn, $query);
                            ?>
                            <script type="text/javascript">window.location = 'students.php';</script>
                            <?php
                        }
                        ?>

                        <form class="form" style="padding: 20px 15%;" role="form" method="post" enctype="multipart/form-data">






                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-user"></i> Name
								</label>
								<div class="col-lg-9">
									<input class="form-control" name="name" value="<?php echo htmlspecialchars($result['std_name']);?>" required>
								</div>
							</div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-id-card"></i> Academic Number
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="acadimic_no" value="<?php echo htmlspecialchars($result['acadimic_no']);?>" required>
                                </div>
                            </div>


                            <?php
                            $id = isset($_GET['id']) ? $_GET['id'] : null;
                            $hideStyle = $id ? 'style="display:none;"' : '';
                            $hideReports = $id ?  'style="margin-top: 40px; justify-content: center "' : 'style="display:none;"';
                            ?>
                            <div class="form-group row" <?php echo $hideStyle; ?>>
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-lock"></i> Password
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" type="password" name="password" value="<?php echo htmlspecialchars($result['password']);?>" required>
                                </div>
                            </div>


                            <?php
                            $id = isset($_GET['id']) ? $_GET['id'] : null;
                            $college_required = $id ? '' : 'required';
                            ?>

                            <div class="form-group row" <?php echo $hideStyle; ?>>
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-building"></i> College
								</label>
                                <div class="col-lg-9">
                                    <?php
                                    include 'include/connection.php';
                                    $cat_que = "SELECT * FROM tbl_college";
                                    $cat_sel = mysqli_query($conn, $cat_que);
                                    $selectedCollegeId = isset($result['college_id']) ? $result['college_id'] : null;
                                    ?>
                                    <select name="college" id="collegeSelect" class="form-control select2-search"
                                        <?php echo $college_required; ?>
                                    >
                                        <option value="">Select a College</option>
                                        <?php while ($data = mysqli_fetch_assoc($cat_sel)) { ?>
                                            <option value="<?php echo $data['id']; ?>"
                                                <?php echo $data['id'] == $selectedCollegeId ? 'selected' : ''; ?>
                                            >
                                                <?php echo htmlspecialchars($data['c_name']); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>


                            <div class="form-group row" <?php echo $hideStyle; ?>>
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-graduation-cap"></i> Major
								</label>
                                <div class="col-lg-9">
                                    <select name="major" id="majorSelect" class="form-control select2-search" <?php echo $college_required; ?>>
                                        <option value="">Select a Major</option>
                                    </select>
                                </div>
                            </div>

                            <script>
                                $(document).ready(function() {
                                    // Initialize Select2 on college and major selects
                                    $('#collegeSelect, #majorSelect').select2({
                                        theme: 'bootstrap4',
                                        width: '100%',
                                        placeholder: function() {
                                            return $(this).find('option[value=""]').text() || 'Select an option';
                                        },
                                        allowClear: true
                                    });

                                    // Load major when editing if college is already selected
                                    <?php if (isset($result['college_id']) && $result['college_id']): ?>
                                    const collegeId = <?php echo $result['college_id']; ?>;
                                    if (collegeId) {
                                        fetch(`get_majors.php?college_id=${collegeId}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                const majorSelect = document.getElementById('majorSelect');
                                                majorSelect.innerHTML = '<option value="">Select a Major</option>';
                                                
                                                data.forEach(major => {
                                                    const option = document.createElement('option');
                                                    option.value = major.id;
                                                    option.textContent = major.m_name + (major.code ? ' (' + major.code + ')' : '');
                                                    <?php if (isset($result['major_id'])): ?>
                                                    if (major.id == <?php echo $result['major_id']; ?>) {
                                                        option.selected = true;
                                                    }
                                                    <?php endif; ?>
                                                    majorSelect.appendChild(option);
                                                });
                                                
                                                $('#majorSelect').select2('destroy').select2({
                                                    theme: 'bootstrap4',
                                                    width: '100%',
                                                    placeholder: 'Select a Major',
                                                    allowClear: true
                                                });
                                            })
                                            .catch(error => {
                                                console.error('Error fetching majors:', error);
                                            });
                                    }
                                    <?php endif; ?>

                                    // Handle college change
                                    $('#collegeSelect').on('change', function () {
                                        const collegeId = $(this).val();
                                        const majorSelect = $('#majorSelect');
                                        
                                        if (collegeId) {
                                            fetch(`get_majors.php?college_id=${collegeId}`)
                                                .then(response => response.json())
                                                .then(data => {
                                                    majorSelect.empty();
                                                    majorSelect.append('<option value="">Select a Major</option>');
                                                    
                                                    data.forEach(major => {
                                                        const option = new Option(
                                                            major.m_name + (major.code ? ' (' + major.code + ')' : ''),
                                                            major.id,
                                                            false,
                                                            false
                                                        );
                                                        majorSelect.append(option);
                                                    });
                                                    
                                                    majorSelect.trigger('change');
                                                })
                                                .catch(error => {
                                                    console.error('Error fetching majors:', error);
                                                });
                                        } else {
                                            majorSelect.empty();
                                            majorSelect.append('<option value="">Select a Major</option>');
                                            majorSelect.trigger('change');
                                        }
                                    });
                                });
                            </script>

                            <div class="form-group row">
								<div class="col-lg-12 text-center" style="margin-top: 30px;">
									<button type="submit" name="submit" class="btn btn-primary">
										<i class="fa fa-save"></i> Save Student
									</button>
									<a href="students.php" class="btn btn-secondary" style="margin-left: 10px;">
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
<!--</html>-->
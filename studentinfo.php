<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<body>
	<div class="container col-lg-11">
	<div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
<!--		--><?php //include 'include/child-tab.php';?>
		<div class="tab-content" id="myTabContent">	
			<div role="tabpanel">
				<div class="card">
					<div class="card-header">
						<h4>Student Info</h4>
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

                        <form class="form" style="padding-right: 20%;padding-left: 20%;" role="form" method="post" enctype="multipart/form-data">

                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">name</label>
								<div class="col-lg-9">
									<input class="form-control" name="name" value="<?php echo $result['std_name'];?>" required>
								</div>
							</div>


                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">Academic Number</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="acadimic_no" value="<?php echo $result['acadimic_no'];?>" >
                                </div>
                            </div>


                            <?php
                            $id = isset($_GET['id']) ? $_GET['id'] : null;
                            $hideStyle = $id ? 'style="display:none;"' : '';
                            ?>
                            <div class="form-group row" <?php echo $hideStyle; ?>>
                                <label class="col-lg-3 col-form-label form-control-label">Password</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="password" value="<?php echo $result['password'];?>" required>
                                </div>
                            </div>


                            <?php
                            $id = isset($_GET['id']) ? $_GET['id'] : null;
                            $college_required = $id ? '' : 'required';
                            ?>

                            <div class="form-group row" <?php echo $hideStyle; ?>>
                                <label class="col-lg-3 col-form-label form-control-label">College</label>
                                <div class="col-lg-9">
                                    <?php
                                    include 'include/connection.php';
                                    $cat_que = "SELECT * FROM tbl_college";
                                    $cat_sel = mysqli_query($conn, $cat_que);
                                    $selectedCollegeId = isset($result['college_id']) ? $result['college_id'] : null;
                                    ?>
                                    <select name="college" id="collegeSelect" class="form-control"

                                    <?php echo $college_required; ?>
<!--                                            required-->

                                    >
                                        <option value="">Select a College</option>
                                        <?php while ($data = mysqli_fetch_assoc($cat_sel)) { ?>
                                            <option value="<?php echo $data['id']; ?>"
                                                <?php echo $data['id'] == $selectedCollegeId ? 'selected' : ''; ?>
                                            >
                                                <?php echo $data['c_name']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>



<!---->
                            <div class="form-group row" <?php echo $hideStyle; ?>>
                                <label class="col-lg-3 col-form-label form-control-label">Major</label>
                                <div class="col-lg-9">
                                    <select name="major" id="majorSelect" class="form-control"
                                    <?php echo $college_required; ?>

                                    <!--                                            required-->
                                    >
                                        <option value="">Select a Major</option>
                                    </select>
                                </div>
                            </div>


                            <script>

                                document.getElementById('collegeSelect').addEventListener('change', function () {
                                    const collegeId = this.value;
                                    const majorSelect = document.getElementById('majorSelect');

                                    if (collegeId) {
                                        fetch(`get_majors.php?college_id=${collegeId}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                // Clear current options
                                                majorSelect.innerHTML = '<option value="">Select a Major</option>';

                                                // Populate new options
                                                data.forEach(major => {
                                                    const option = document.createElement('option');
                                                    option.value = major.id;
                                                    option.textContent = major.m_name;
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
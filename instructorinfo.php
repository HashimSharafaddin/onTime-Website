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
						<h4><i class="fa fa-chalkboard-teacher"></i> Instructor Information</h4>
					</div>
					<div class="card-body">


                        <?php
                        $id = $_GET['id'];
                        $query = "SELECT * FROM tbl_instructor WHERE id = '".$id."'";
                        $ms = mysqli_query($conn, $query);
                        $result = mysqli_fetch_assoc($ms);

                        if (isset($_POST['submit'])) {

                            $name = $_POST['name'];
                            $college = $_POST['college'];
                            $emp_no = $_POST['emp_no'];
                            $email = $_POST['email'];
                            $password = $_POST['password'];
                            $user = $_SESSION['id'];

                            if (isset($_GET['id']) && !empty($_GET['id'])) { // update
                                $id = $_GET['id'];
                                $query = "UPDATE tbl_instructor SET inst_name = '".$name."', emp_no = '".$emp_no."',
                                 email = '".$email."', college_id = '".$college."' WHERE id = '".$id."'";
                            }
                            else {// add new

                                $query = "INSERT INTO tbl_instructor (inst_name, emp_no, email, password, college_id, created_user ) 
                                        VALUES ('".$name."', '".$emp_no."', '".$email."','".$password."', '".$college."', '".$user."')";
                            }

                            mysqli_query($conn, $query);
                            ?>
                            <script type="text/javascript">window.location = 'instructorlist.php';</script>
                            <?php
                        }
                        ?>

                        <form class="form" style="padding: 20px 15%;" role="form" method="post" enctype="multipart/form-data">

                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-user"></i> Name
								</label>
								<div class="col-lg-9">
									<input class="form-control" name="name" value="<?php echo htmlspecialchars($result['inst_name']);?>" required>
								</div>
							</div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-id-badge"></i> Employee Number
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="emp_no" value="<?php echo htmlspecialchars($result['emp_no']);?>" required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-envelope"></i> Email
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" type="email" name="email" value="<?php echo htmlspecialchars($result['email']);?>" required>
                                </div>
                            </div>



                            <?php
                            $id = isset($_GET['id']) ? $_GET['id'] : null;
                            $hideStyle = $id ? 'style="display:none;"' : '';
                            ?>

                            <div class="form-group row" <?php echo $hideStyle; ?>>
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-lock"></i> Password
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" type="password" name="password" value="<?php echo htmlspecialchars($result['password']);?>" required>
                                </div>
                            </div>





                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-building"></i> College
								</label>
								<div class="col-lg-9">
									<?php
										include 'include/connection.php';
										$cat_que = "SELECT * FROM tbl_college";
										$cat_sel = mysqli_query($conn, $cat_que);
										$cat_sel_equals = mysqli_query($conn, $cat_que);
										$data_name = mysqli_fetch_assoc($cat_sel_equals);
									?>
									<select name="college" class="form-control select2-search" required>
										<option value="">Select a College</option>
										<?php while ($data = mysqli_fetch_assoc($cat_sel)) {
											if ($data['id'] == $result['college_id']) {?>
												<option selected value="<?php echo $data['id'];?>">
													<?php echo htmlspecialchars($data['c_name']);?>
												</option>
											<?php } else { ?>
												<option value="<?php echo $data['id'];?>">
													<?php echo htmlspecialchars($data['c_name']);?>
												</option>
											}
										<?php }} ?>
									</select>
								</div>
							</div>   



							<div class="form-group row">
								<div class="col-lg-12 text-center" style="margin-top: 30px;">
									<button type="submit" name="submit" class="btn btn-primary">
										<i class="fa fa-save"></i> Save Instructor
									</button>
									<a href="instructorlist.php" class="btn btn-secondary" style="margin-left: 10px;">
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
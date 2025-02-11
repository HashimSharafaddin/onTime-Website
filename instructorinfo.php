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
						<h4>Instructor Info</h4>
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

                        <form class="form" style="padding-right: 20%;padding-left: 20%;" role="form" method="post" enctype="multipart/form-data">

                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">name</label>
								<div class="col-lg-9">
									<input class="form-control" name="name" value="<?php echo $result['inst_name'];?>" required>
								</div>
							</div>


                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">Employee Number</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="emp_no" value="<?php echo $result['emp_no'];?>" >
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">Email</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="email" value="<?php echo $result['email'];?>" required>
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





                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">College</label>
								<div class="col-lg-9">
									<?php
										include 'include/connection.php';
										$cat_que = "SELECT * FROM tbl_college";
										$cat_sel = mysqli_query($conn, $cat_que);
										$cat_sel_equals = mysqli_query($conn, $cat_que);
										$data_name = mysqli_fetch_assoc($cat_sel_equals);
									?>
									<select name="college" class="form-control" required>
										<?php while ($data = mysqli_fetch_assoc($cat_sel)) {
											if ($data['id'] == $result['college_id']) {?>
												<option selected="<?php echo $result['college_id'];?>" value="<?php echo $data['id'];?>">
													<?php echo $data['c_name'];?>
												</option>
											<?php } else { ?>
												<option value="<?php echo $data['id'];?>">
													<?php echo $data['c_name'];?>
												</option>
											}
										<?php }} ?>
									</select>
								</div>
							</div>   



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
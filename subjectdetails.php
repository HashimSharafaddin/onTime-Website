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
						<h4><i class="fa fa-book"></i> Subject Information</h4>
					</div>
					<div class="card-body">
                        <?php
                        $id = $_GET['id'];
                        $query = "SELECT * FROM tbl_subject WHERE id = '".$id."'";
                        $ms = mysqli_query($conn, $query);
                        $result = mysqli_fetch_assoc($ms);

                        if (isset($_POST['submit'])) {
                            $admin_id = $_SESSION['id'];

                            $name = $_POST['name'];
                            $code = $_POST['code'];
                            $major = $_POST['major'];


                            if (isset($_GET['id']) && !empty($_GET['id'])) { // update
                                $id = $_GET['id'];
                                $query = "UPDATE tbl_subject SET sbj_name = '".$name."', sbj_code = '".$code."', major_id = '".$major."', created_user = '".$admin_id."' WHERE id = '".$id."'";
                            }
                            else {// add new
                                $query = "INSERT INTO tbl_subject (sbj_name, sbj_code, major_id, created_user) VALUES ('".$name."', '".$code."', '".$major."', '".$admin_id."')";
                            }

                            mysqli_query($conn, $query);



                            ?>
                            <script type="text/javascript">window.location = 'subjects.php';</script>
                            <?php
                        }

                        ?>




                        <form class="form" style="padding: 20px 15%;" role="form" method="post"  enctype="multipart/form-data">


                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-book"></i> Subject Name
								</label>
								<div class="col-lg-9">
									<input class="form-control" name="name" value="<?php echo htmlspecialchars($result['sbj_name']);?>" required>
								</div>
							</div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-code"></i> Subject Code
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="code" value="<?php echo htmlspecialchars($result['sbj_code']);?>" required>
                                </div>
                            </div>

                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-graduation-cap"></i> Major
								</label>
								<div class="col-lg-9">
									<?php
										include 'include/connection.php';
										$cat_que = "SELECT * FROM tbl_major";
										$cat_sel = mysqli_query($conn, $cat_que);
										$cat_sel_equals = mysqli_query($conn, $cat_que);
										$data_name = mysqli_fetch_assoc($cat_sel_equals);
									?>
									<select name="major" class="form-control select2-search" required>
										<option value="">Select a Major</option>
										<?php while ($data = mysqli_fetch_assoc($cat_sel)) {
											if ($data['id'] == $result['major_id']) {?>
												<option selected value="<?php echo $data['id'];?>">
													<?php echo htmlspecialchars($data['m_name']); ?> (<?php echo htmlspecialchars($data['code']); ?>)
												</option>
											<?php }
                                            else { ?>
												<option value="<?php echo $data['id'];?>">
													<?php echo htmlspecialchars($data['m_name']); ?> (<?php echo htmlspecialchars($data['code']); ?>)
												</option>
											}
										<?php }} ?>
									</select>
								</div>
							</div>   



							<div class="form-group row">
								<div class="col-lg-12 text-center" style="margin-top: 30px;">
									<button type="submit" name="submit" class="btn btn-primary">
										<i class="fa fa-save"></i> Save Subject
									</button>
									<a href="subjects.php" class="btn btn-secondary" style="margin-left: 10px;">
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
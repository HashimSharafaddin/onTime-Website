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
						<h4><i class="fa fa-graduation-cap"></i> Add Major</h4>
					</div>
					<div class="card-body">
						<form class="form" style="padding: 20px 15%;" role="form" method="post" action="action/add_major.php" enctype="multipart/form-data">

                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-graduation-cap"></i> Major Name
								</label>
								<div class="col-lg-9">
									<input class="form-control" name="name" required>
								</div>
							</div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-code"></i> Code
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="m_code" required>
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
											if (isset($_GET['c_id']) && $data['id'] == $_GET['c_id']) {?>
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
										<i class="fa fa-save"></i> Save Major
									</button>
									<a href="majorslist.php" class="btn btn-secondary" style="margin-left: 10px;">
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
<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<body>
	<div class="container">
	<div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
<!--		--><?php //include 'include/child-tab.php';?>
		<div class="tab-content" id="myTabContent">	
			<div role="tabpanel">
				<div class="card">
					<div class="card-header">
						<h4>Edit</h4>
					</div>
				<div class="card-body">
				<?php
					$id = $_GET['edit_pack'];
					$query = "SELECT * FROM tbl_major WHERE id = '".$id."'";

					$ms = mysqli_query($conn, $query);
					$result = mysqli_fetch_assoc($ms);

					if (isset($_POST['submit'])) {
					
						$name = addslashes($_POST['name']);
				        $category = $_POST['college'];
				        $m_code = $_POST['m_code'];


                        $query = "UPDATE tbl_major SET m_name = '".$name."', code = '".$m_code."', college_id = '".$category."' WHERE id = '".$id."'";

                        mysqli_query($conn, $query);

                        ?>
                        <script type="text/javascript"> window.location = 'majorslist.php'; </script>
                        <?php


					}
				?>


					<form class="form" style="padding-right: 20%;padding-left: 20%;" role="form" method="post" enctype="multipart/form-data">

                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label form-control-label">Major name</label>
                            <div class="col-lg-9">
                                <input class="form-control" name="name" value="<?php echo $result['m_name'];?>" required>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label form-control-label">Code</label>
                            <div class="col-lg-9">
                                <input class="form-control" name="m_code" value="<?php echo $result['code'];?>" >
                            </div>
                        </div>



							<div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">College</label>
								<div class="col-lg-9">
									<?php
										include 'include/connection.php';
										$cat_que = "SELECT * FROM tbl_college";
										$cat_sel = mysqli_query($conn, $cat_que);
										$cat_sel_equals = mysqli_query($conn, "SELECT * FROM tbl_major WHERE id = '".$id."'");
										$data_name = mysqli_fetch_assoc($cat_sel_equals);
									?>
									<select name="college" class="form-control" required>
										<?php while ($data = mysqli_fetch_assoc($cat_sel)) {
											if ($data['id'] == $data_name['college_id']) {?>
												<option selected="<?php echo $data_name['college_id'];?>" value="<?php echo $data['id'];?>">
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
									<input type="submit" <?php 
										if ($demoOrLive == "1") { ?>
											name="submit"
									<?php } else { ?>
											onclick="return confirm('Demo version not working.')"
									<?php } ?> 
									class="btn btn-primary" value="Save">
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
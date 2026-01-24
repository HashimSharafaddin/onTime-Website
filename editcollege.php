<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<body>
	<div class="container">
	<div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
		<?php include 'include/child-tab.php';?>
		<div class="tab-content" id="myTabContent">	
			<div role="tabpanel">
				<div class="card">
					<div class="card-header">
						<h4><i class="fa fa-edit"></i> Edit College</h4>
					</div>
				<div class="card-body">
				<?php
					$id = $_GET['c_id'];
					$query = "SELECT * FROM tbl_college WHERE id = '".$id."'";

					$ms = mysqli_query($conn, $query);
					$result = mysqli_fetch_assoc($ms);

					if (isset($_POST['submit'])) {
					
						$name = addslashes($_POST['name']);


                        $query = "UPDATE tbl_college SET c_name = '".$name."' WHERE id = '".$id."'";

                        mysqli_query($conn, $query);

                        ?>
                        <script type="text/javascript"> window.location = 'home'; </script>
                        <?php


					}
				?>


					<form class="form" style="padding: 20px 15%;" role="form" method="post" enctype="multipart/form-data">

                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label form-control-label">
								<i class="fa fa-building"></i> College Name
							</label>
                            <div class="col-lg-9">
                                <input class="form-control" name="name" value="<?php echo htmlspecialchars($result['c_name']);?>" required>
                            </div>
                        </div>







	                        <div class="form-group row">
								<div class="col-lg-12 text-center" style="margin-top: 30px;">
									<button type="submit" <?php 
										if ($demoOrLive == "1") { ?>
											name="submit"
									<?php }
                                        else { ?>
											onclick="return confirm('Demo version not working.')"
									<?php } ?> 
									class="btn btn-primary">
										<i class="fa fa-save"></i> Save College
									</button>
									<a href="collegelist.php" class="btn btn-secondary" style="margin-left: 10px;">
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
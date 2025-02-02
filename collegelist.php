<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<?php include 'design/side_nav.php';?>

<body>
<!--	<div class="container col-lg-11">-->

<div class="mcontainer">

	<div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
        <div class="tab-content" id="myTabContent">
			<div role="tabpanel">
				<div class="card">
					<div class="card-header">
						<h4>Colleges</h4>
					</div>






					<div class="card-body">
						<div class="table-responsive">
							<table id="userList" class="table table-bordered table-hover table-striped">
								<thead class="thead-light">
								<tr>
                                    <th scope="col" style="width: 10%;">#</th>
                                    <th scope="col" style="width: 50%;">Name</th>
                                    <th scope="col" style="width: 20%;">Action</th>
								</tr>
								</thead>
								<tbody>
									<?php
										$employee = mysqli_query($conn, "SELECT * from tbl_college  ORDER BY id DESC");
										while($row = mysqli_fetch_array($employee))
										{ ?>
											<tr>
											<td><?php echo $row['id'] ?></td>
											<td><?php echo $row['c_name']?></td>

											<td>
												<?php 
                                                if ($demoOrLive == "1") { ?>
                                                    <a href="editcollege.php?c_id=<?php echo $row['id'];?>" class="btn btn-success"><i class="fa fa-edit"></i></a>
												<?php }
                                                 else {?>
                                                     <a href="#view/" class="btn btn-success"><i class="fa fa-edit"></i></a>
                                                 <?php } ?>

                                                <?php
                                                if ($demoOrLive == "1") { ?>
                                                    <a href="addmajor.php?c_id=<?php echo $row['id'];?>" class="btn btn-info"><i class="fa fa-plus"></i></a>
                                                <?php }

                                                else {?>
                                                    <a href="#view/" class="btn btn-info"><i class="fa fa-plus"></i></a>
                                                <?php } ?>

											</td>
											</tr>
										<?php }
									?>						
								</tbody>
							</table>
						</div>
					</div>			
				</div>
			</div>
		</div>
	</div>
</div>
<?php //include 'include/footer.php';?>
</body>
</html>
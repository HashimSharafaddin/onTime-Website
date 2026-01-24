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
						<div class="row" style="justify-content: space-between; align-items: center; margin: 0;">
							<h4><i class="fa fa-building"></i> Colleges Management</h4>
						</div>
					</div>






					<div class="card-body">
						<div class="table-responsive">
							<table id="userList" class="table table-bordered table-hover table-striped">
								<thead class="thead-light">
								<tr>
                                    <th scope="col" style="width: 10%;"><i class="fa fa-hashtag"></i> #</th>
                                    <th scope="col" style="width: 50%;"><i class="fa fa-building"></i> Name</th>
                                    <th scope="col" style="width: 20%;"><i class="fa fa-cog"></i> Actions</th>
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

											<td class="table-actions">
												<?php 
                                                if ($demoOrLive == "1") { ?>
                                                    <a href="editcollege.php?c_id=<?php echo $row['id'];?>" 
                                                       class="btn btn-success btn-sm" 
                                                       title="Edit College">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
												<?php }
                                                 else {?>
                                                     <a href="#view/" class="btn btn-success btn-sm" title="Edit College">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                 <?php } ?>

                                                <?php
                                                if ($demoOrLive == "1") { ?>
                                                    <a href="addmajor.php?c_id=<?php echo $row['id'];?>" 
                                                       class="btn btn-info btn-sm" 
                                                       title="Add Major">
                                                        <i class="fa fa-plus"></i>
                                                    </a>
                                                <?php }
                                                else {?>
                                                    <a href="#view/" class="btn btn-info btn-sm" title="Add Major">
                                                        <i class="fa fa-plus"></i>
                                                    </a>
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
<?php include 'include/footer.php';?>
</body>
</html>
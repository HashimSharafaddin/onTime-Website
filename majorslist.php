<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<?php include 'design/side_nav.php';?>


<body>
<!--	<div class="container col-lg-11">-->
<div class="mcontainer">



     <div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
<!--		--><?php //include 'include/child-tab.php';?>
		<div class="tab-content" id="myTabContent">
			<div role="tabpanel">
				<div class="card">


                    <div class="card-header">
                        <div class="row" style="justify-content: space-between; padding: 20px">
                            <h4>Majors</h4>
                            <button onclick="window.location.href='addmajor.php'"  class="btn btn-primary">Add majors</button>
                        </div>

                    </div>


					<div class="card-body">
						<div class="table-responsive">
							<table id="userList" class="table table-bordered table-hover table-striped">
								<thead class="thead-light">
								<tr>
									<th scope="col">#</th>
									<th scope="col">Name</th>
									<th scope="col">Code</th>
									<th scope="col">College</th>
									<th scope="col">Action</th>
								</tr>
								</thead>
								<tbody>
									<?php
										$employee = mysqli_query($conn, "SELECT m.*, c.id AS c_id, c_name FROM tbl_major AS m JOIN tbl_college AS c ON m.college_id = c.id ORDER BY m.id DESC;");
										while($row = mysqli_fetch_array($employee))
										{ ?>
											<tr>
											<td><?php echo $row['id'] ?></td>
											<td><?php echo $row['m_name']?></td>
											<td><?php echo $row['code']; ?></td>
											<td><?php echo $row['c_name']; ?></td>


											<td>
												<?php 
													if ($demoOrLive == "1") { ?>
														<a href="editmajor.php?edit_pack=<?php echo $row['id'];?>" class="btn btn-success"><i class="fa fa-edit"></i></a>
												<?php } else {?>
														<a href="#view/" class="btn btn-success"><i class="fa fa-edit"></i></a>
												<?php } ?>
												&ensp;
												<?php
													if($row['status']=="0"){?>

														<span class="badge badge-success-lighten" style="color: #0acf97; background-color: rgba(10,207,151,.18);">Disabled</span>
													<?php }

                                                    else { ?>
                                                        <?php
															if ($demoOrLive == "1") { ?>
																<a href="subjectdetails.php" class="btn btn-info"><i class="fa fa-plus"></i></a>
                                                            <?php }

                                                            else {?>
																<a href="#view/" class="btn btn-info"><i class="fa fa-plus"></i></a>

                                                            <?php } ?>

                                                    <?php }
												?>
												&ensp;
												<?php 
													if ($demoOrLive == "1") { ?>
														<a href="action/delete_major.php?major_id=<?php echo $row['id'];?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this news?')"><i class="fa fa-trash"></i></a>
												<?php } else {?>
														<a href="#view/" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this Ebook?')"><i class="fa fa-trash"></i></a>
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
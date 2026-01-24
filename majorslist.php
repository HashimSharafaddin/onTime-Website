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
                        <div class="row" style="justify-content: space-between; align-items: center; margin: 0;">
                            <h4><i class="fa fa-graduation-cap"></i> Majors Management</h4>
                            <button onclick="window.location.href='addmajor.php'"  class="btn btn-primary">
                                <i class="fa fa-plus-circle"></i> Add Major
                            </button>
                        </div>
                    </div>


					<div class="card-body">
                        <?php
                        // Display success/error messages
                        if (isset($_SESSION['success_msg'])) {
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fa fa-check-circle"></i> ' . htmlspecialchars($_SESSION['success_msg']) . '
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>';
                            unset($_SESSION['success_msg']);
                        }
                        if (isset($_SESSION['error_msg'])) {
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fa fa-exclamation-circle"></i> ' . htmlspecialchars($_SESSION['error_msg']) . '
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>';
                            unset($_SESSION['error_msg']);
                        }
                        ?>
						<div class="table-responsive">
							<table id="userList" class="table table-bordered table-hover table-striped">
								<thead class="thead-light">
								<tr>
									<th scope="col"><i class="fa fa-hashtag"></i> #</th>
									<th scope="col"><i class="fa fa-graduation-cap"></i> Name</th>
									<th scope="col"><i class="fa fa-code"></i> Code</th>
									<th scope="col"><i class="fa fa-building"></i> College</th>
									<th scope="col"><i class="fa fa-cog"></i> Actions</th>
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


											<td class="table-actions">
												<?php 
													if ($demoOrLive == "1") { ?>
														<a href="editmajor.php?edit_pack=<?php echo $row['id'];?>" 
														   class="btn btn-success btn-sm" 
														   title="Edit Major">
															<i class="fa fa-edit"></i>
														</a>
												<?php } else {?>
														<a href="#view/" class="btn btn-success btn-sm" title="Edit Major">
															<i class="fa fa-edit"></i>
														</a>
												<?php } ?>
												
												<?php
													if($row['status']=="0"){?>
														<span class="badge badge-success-lighten">
															<i class="fa fa-ban"></i> Disabled
														</span>
													<?php }
                                                    else { ?>
                                                        <?php
															if ($demoOrLive == "1") { ?>
																<a href="subjectdetails.php" 
																   class="btn btn-info btn-sm" 
																   title="Add Subject">
																	<i class="fa fa-plus"></i>
																</a>
                                                            <?php }
                                                            else {?>
																<a href="#view/" class="btn btn-info btn-sm" title="Add Subject">
																	<i class="fa fa-plus"></i>
																</a>
                                                            <?php } ?>
                                                    <?php }
												?>
												
												<?php 
													if ($demoOrLive == "1") { ?>
														<a href="action/delete_major.php?major_id=<?php echo $row['id'];?>" 
														   class="btn btn-danger btn-sm" 
														   onclick="return confirm('Are you sure you want to delete this major?')"
														   title="Delete Major">
															<i class="fa fa-trash"></i>
														</a>
												<?php } else {?>
														<a href="#view/" 
														   class="btn btn-danger btn-sm" 
														   onclick="return confirm('Are you sure you want to delete this major?')"
														   title="Delete Major">
															<i class="fa fa-trash"></i>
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
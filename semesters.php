<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<?php include 'design/side_nav.php';?>


<body>
<div class="mcontainer">



     <div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
         <div class="tab-content" id="myTabContent">
			<div role="tabpanel">
				<div class="card">


                    <div class="card-header">
                        <div class="row" style="justify-content: space-between; padding: 20px">
                            <h4>Semesters</h4>
                            <button onclick="window.location.href='semesterinfo.php'"  class="btn btn-primary">Add Semester</button>
                        </div>

                    </div>


					<div class="card-body">
						<div class="table-responsive">
							<table id="userList" class="table table-bordered table-hover table-striped">
								<thead class="thead-light">
								<tr>
									<th scope="col">#</th>
									<th scope="col">Name</th>
									<th scope="col">From</th>
									<th scope="col">To</th>
									<th scope="col">Status</th>
									<th scope="col">Actions</th>
								</tr>
								</thead>
								<tbody>
									<?php
										$employee = mysqli_query($conn, "SELECT *  FROM tbl_semester  ORDER BY id DESC;");
										while($row = mysqli_fetch_array($employee))
										{ ?>
											<tr>
											<td><?php echo $row['id'] ?></td>
											<td><?php echo $row['name']?></td>
											<td><?php echo $row['from_date']?></td>
											<td><?php echo $row['to_date']?></td>
                                            <td>
                                                <?php
                                                if ($row['status_flag'] == "1") { ?>
                                                    <span class="badge badge-success-lighten" style="color: lightgreen; background-color: #979797; padding: 8px; font-size: 15px">Active</span>

                                                 <?php } else {?>
                                                    <span class="badge badge-dark-lighten" style="color: red; background-color: #979797; padding: 8px; font-size: 15px" >Done</span>
                                                <?php } ?>
                                                &ensp;
                                            </td>


											<td>
												<?php 
													if ($demoOrLive == "1") { ?>
<!--														<a href="editmajor.php?edit_pack=--><?php //echo $row['id'];?><!--" class="btn btn-success"><i class="fa fa-edit"></i></a>-->
												<?php } else {?>
														<a href="#view/" class="btn btn-success"><i class="fa fa-edit"></i></a>
                                                    <?php } ?>
												&ensp;

                                                <?php
													if ($demoOrLive == "1") { ?>
<!--														<a href="action/delete_major.php?major_id=--><?php //echo $row['id'];?><!--" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this news?')"><i class="fa fa-trash"></i></a>-->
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
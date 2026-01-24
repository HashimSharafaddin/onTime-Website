<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<?php include 'design/side_nav.php';?>
<body>
<!--	<div class="container col-lg-11">-->

<div class="mcontainer">

	<div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">

<!--        <div class="title">-->
<!--            <ion-icon name="speedometer"></ion-icon>-->
<!--            <span class="text">Dashboard</span>-->
<!--        </div>-->
<!--		--><?php //include 'include/child-tab.php';?>
		<div class="tab-content" id="myTabContent">	
			<div role="tabpanel">
				<div class="card">





                    <div class="card-header">
                        <div class="row" style="justify-content: space-between; align-items: center; margin: 0;">
                            <h4><i class="fa fa-chalkboard-teacher"></i> Instructors Management</h4>
                            <button onclick="window.location.href='instructorinfo.php'"  class="btn btn-primary">
                                <i class="fa fa-user-plus"></i> Add Instructor
                            </button>
                        </div>
                    </div>



                    <?php
                    if (isset($_GET['id_inst'])) {
                        $deleteNews = $_GET['id_inst'];
                        $news_del = "DELETE FROM tbl_instructor WHERE id = '".$deleteNews."'";
                        $news_del_path = "SELECT * FROM tbl_class WHERE instructor_id = '".$deleteNews."'";
                        $que_del_path = mysqli_query($conn, $news_del_path);
                        $datas = mysqli_fetch_assoc($que_del_path);

                        $que_del = mysqli_query($conn, $news_del);
                    }
                    ?>



                    <div class="card-body">
						<div class="table-responsive">
							<table id="userList" class="table table-bordered table-hover table-striped">
								<thead class="thead-light">
								<tr>
									<th scope="col"><i class="fa fa-hashtag"></i> #</th>
									<th scope="col"><i class="fa fa-user"></i> Name</th>
									<th scope="col"><i class="fa fa-id-badge"></i> Employee Number</th>
									<th scope="col"><i class="fa fa-building"></i> College</th>
									<th scope="col"><i class="fa fa-cog"></i> Actions</th>
								</tr>
								</thead>
								<tbody>
									<?php
                                    $employee = mysqli_query($conn, "SELECT s.*, c.id AS c_id, c_name  FROM tbl_instructor AS s JOIN tbl_college AS c ON s.college_id = c.id ORDER BY s.id DESC;");

                                    while($row = mysqli_fetch_array($employee))
										{ ?>
											<tr>
											<td><?php echo $row['id'] ?></td>
											<td><?php echo $row['inst_name']?></td>
											<td><?php echo $row['emp_no']; ?></td>
                                            <td><?php echo $row['c_name']; ?></td>


											<td class="table-actions">
                                                <a href="instructorinfo.php?id=<?php echo $row['id'];?>" 
                                                   class="btn btn-success btn-sm" 
                                                   title="Edit Instructor">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a href="?id_inst=<?php echo $row['id'];?>" 
                                                   class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Are you sure you want to delete this instructor?')" 
                                                   title="Delete Instructor">
                                                    <i class="fa fa-trash"></i>
                                                </a>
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
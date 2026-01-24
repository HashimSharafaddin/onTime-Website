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
                            <h4><i class="fa fa-users"></i> Students Management</h4>
                            <button onclick="window.location.href='studentinfo.php'"  class="btn btn-primary">
                                <i class="fa fa-user-plus"></i> Add Student
                            </button>
                        </div>

                    </div>






                    <div class="card-body">
                        <?php
                        if (isset($_GET['id_user'])) {
                            $deleteNews = $_GET['id_user'];
                            $news_del = "DELETE FROM tbl_student WHERE id = '".$deleteNews."'";
                            $news_del_path = "SELECT * FROM tbl_class_students WHERE student_id = '".$deleteNews."'";
                            $que_del_path = mysqli_query($conn, $news_del_path);
                            $datas = mysqli_fetch_assoc($que_del_path);

                            $que_del = mysqli_query($conn, $news_del);
                        }
                        ?>

						<div class="table-responsive">
							<table id="userList" class="table table-bordered table-hover table-striped">
								<thead class="thead-light">
								<tr>

                                    <th scope="col"><i class="fa fa-hashtag"></i> #</th>
                                    <th scope="col"><i class="fa fa-user"></i> Name</th>
                                    <th scope="col"><i class="fa fa-id-card"></i> Academic Number</th>
                                    <th scope="col"><i class="fa fa-building"></i> College</th>
                                    <th scope="col"><i class="fa fa-graduation-cap"></i> Major</th>
                                    <th scope="col"><i class="fa fa-info-circle"></i> Status</th>
                                    <th scope="col"><i class="fa fa-cog"></i> Actions</th>

								</tr>
								</thead>
								<tbody>
									<?php
                                    $employee = mysqli_query($conn, "SELECT s.*, m.id AS m_id,  c.id AS c_id, m_name,  c_name  FROM tbl_student AS s JOIN tbl_major AS m ON m.id = s.major_id  JOIN tbl_college AS c ON s.college_id = c.id ORDER BY s.id DESC;");

                                    while($row = mysqli_fetch_array($employee))
                                    { ?>
                                        <tr>

                                            <td><?php echo $row['id'] ?></td>
											<td><?php echo $row['std_name']?></td>
											<td><?php echo $row['acadimic_no']; ?></td>
											<td><?php echo $row['c_name']; ?></td>
											<td><?php echo $row['m_name']; ?></td>

                                            <td>
												<?php
													if($row['is_active']=="1"){?>
                                                        <span class="badge badge-success-lighten" style="color: #0acf97; background-color: rgba(10,207,151,.18);">
                                                            <i class="fa fa-check-circle"></i> Active
                                                        </span>
													<?php }

                                                    else if($row['is_active'] =="2"){?>
														<span class="badge badge-dark-lighten" style="color: #000000; background-color: rgba(49,58,70,.18);">
                                                            <i class="fa fa-times-circle"></i> Not active
                                                        </span>
													<?php }

												?>
                                            </td>

											<td>
                                                <a href="studentinfo.php?id=<?php echo $row['id'];?>" 
                                                   class="btn btn-success btn-sm" 
                                                   style="margin: 2px;"
                                                   title="Edit Student">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                <a href="studentreport.php?id=<?php echo $row['id'];?>" 
                                                   class="btn btn-primary btn-sm" 
                                                   style="margin:2px;"
                                                   title="View Report">
                                                    <i class="fa fa-file-alt"></i>
                                                </a>

                                                <a href="?id_user=<?php echo $row['id'];?>" 
                                                   class="btn btn-danger btn-sm" 
                                                   style="margin: 2px;" 
                                                   onclick="return confirm('Are you sure you want to delete this student?')"
                                                   title="Delete Student">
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

</div>
<?php include 'include/footer.php';?>
</body>
</html>
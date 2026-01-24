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
                        <div class="row" style="justify-content: space-between; align-items: center; margin: 0;">
                            <h4><i class="fa fa-file-text"></i> Excuses Management</h4>
                        </div>
                    </div>



                    <div class="card-body">
						<div class="table-responsive">
							<table id="userList" class="table table-bordered table-hover table-striped">
								<thead class="thead-light">
								<tr>
                                    <th scope="col"><i class="fa fa-user"></i> Student</th>
                                    <th scope="col"><i class="fa fa-book"></i> Class</th>
                                    <th scope="col"><i class="fa fa-calendar"></i> Lecture Date</th>
                                    <th scope="col"><i class="fa fa-comment"></i> Reason of Excuse</th>
                                    <th scope="col"><i class="fa fa-clock"></i> Add Date</th>
                                    <th scope="col"><i class="fa fa-info-circle"></i> Status</th>
                                    <th scope="col"><i class="fa fa-cog"></i> Actions</th>
								</tr>
								</thead>
								<tbody>
									<?php
                                    $employee = mysqli_query($conn, "
                                                                        SELECT e.*,  st.std_name AS student_name, lc.lec_date, sbj_name, sbj.sbj_code 
                                                                        FROM  tbl_excuses e
                                                                        JOIN tbl_class AS s ON e.class_id = s.id
                                                                        JOIN tbl_student AS st ON st.id = e.student_id
                                                                        JOIN tbl_lectures AS lc ON lc.id = e.lec_id
                                                                        JOIN tbl_subject AS sbj ON sbj.id = s.subject_id  
                                                                        
                                                                         ORDER BY e.id DESC;");

                                    while($row = mysqli_fetch_array($employee))
                                    { ?>
                                        <tr>

                                            <td><?php echo $row['student_name'] ?></td>
											<td><?php echo $row['sbj_name'] ?> (<?php echo $row['sbj_code'] ?>)</td>
											<td><?php echo $row['lec_date']; ?></td>
											<td><?php echo $row['title']; ?></td>
											<td><?php echo $row['create_date']; ?></td>
                                            <td>
                                                <?php
                                                if($row['approve_flag']=="1"){?>
                                                    <span class="badge badge-success-lighten">
                                                        <i class="fa fa-check-circle"></i> Approved
                                                    </span>
                                                <?php }
                                                else if($row['approve_flag'] =="2"){?>
                                                    <span class="badge badge-danger-lighten">
                                                        <i class="fa fa-times-circle"></i> Rejected
                                                    </span>
                                                <?php }
                                                else if($row['approve_flag'] =="0"){?>
                                                    <span class="badge badge-warning-lighten">
                                                        <i class="fa fa-clock"></i> New
                                                    </span>
                                                <?php }
                                                ?>
                                            </td>

											<td class="table-actions">
                                                <a href="excuseDetails.php?id=<?php echo $row['id'];?>" 
                                                   class="btn btn-success btn-sm" 
                                                   title="View/Edit Excuse">
                                                    <i class="fa fa-edit"></i>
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
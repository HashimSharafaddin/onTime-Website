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
                            <h4>Excuses</h4>
                        </div>

                    </div>



                    <div class="card-body">
						<div class="table-responsive">
							<table id="userList" class="table table-bordered table-hover table-striped">
								<thead class="thead-light">
								<tr>

                                    <th scope="col">Student</th>
                                    <th scope="col">Class</th>
                                    <th scope="col">Lecture Date</th>
                                    <th scope="col">Reason of Excuse</th>
                                    <th scope="col">Add Date</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>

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
                                                    <span class="badge badge-success-lighten" style="color: #0acf97; background-color: rgba(10,207,151,.18);">Approved</span>
                                                <?php }

                                                else if($row['approve_flag'] =="2"){?>
                                                    <span class="badge badge-dark-lighten" style="color: #FFFFFF; background-color: red;">Reject</span>
                                                <?php }

                                                else if($row['approve_flag'] =="0"){?>
                                                    <span class="badge badge-dark-lighten" style="color: #000000; background-color: rgba(49,58,70,.18);">New</span>
                                                <?php }

                                                ?>
                                            </td>

											<td>
                                                <a href="excuseDetails.php?id=<?php echo $row['id'];?>" class="btn btn-success" style="margin-left: 10px;margin-right: 10px;"><i class="fa fa-edit" title="Edit"></i></a>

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
<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<body>
	<div class="container col-lg-11">
	<div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
		<?php include 'include/child-tab.php';?>
		<div class="tab-content" id="myTabContent">	
			<div role="tabpanel">
				<div class="card">

                    <div class="card-header">
                        <h4>Lectures</h4>
<!--                        <a href="classinfo.php">Add Class</a>-->
                    </div>


                    <div class="card-body">

						<div class="table-responsive">
							<table id="userList" class="table table-bordered table-hover table-striped">
								<thead class="thead-light">
								<tr>

                                    <th scope="col">Subject</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Classroom</th>
                                    <th scope="col">Instructor</th>
<!--                                    <th scope="col">Students count</th>-->
                                    <th scope="col">Presents</th>
                                    <th scope="col">Excuses</th>
                                    <th scope="col">Absents</th>
                                    <th scope="col">Action</th>

								</tr>
								</thead>
								<tbody>
									<?php

                                    $c_id = $_GET['c_id'];

                                    $query = "
                                    SELECT l.* ,
                                    (SELECT COUNT(id) from tbl_class_students where class_id = l.class_id) as studentsCount,
                                    (SELECT inst_name from tbl_instructor where id = l.instructor_id) as inst_name,
                                    (SELECT sbj_name from tbl_subject where sbj_code = l.sbj_code) as sbj_name,
                                    (SELECT COUNT( lec_code) from tbl_lecture_dtl where lec_code = l.lec_code) as presentCount ,
                                    (SELECT COUNT(lec_code) from tbl_excuses where lec_code = l.lec_code AND approve_flag = 1 ) as excusesCount ,
                                    (SELECT studentsCount - (excusesCount + presentCount) ) AS absentCount
                                     From tbl_lectures l  WHERE l.class_id = '".$c_id."'";


                                    $employee = mysqli_query($conn, $query);

                                    while($row = mysqli_fetch_array($employee))
                                    { ?>
                                        <tr>

                                            <td><?php echo $row['sbj_name'] ?> (<?php echo $row['sbj_code'] ?>)</td>
                                            <td><?php echo $row['lec_date'] ?> <?php echo $row['day_name'] ?></td>

											<td><?php echo $row['classroom_no']; ?></td>
											<td><?php echo $row['inst_name']; ?></td>

<!--											<td>--><?php //echo $row['students_count']; ?><!--</td>-->
											<td><?php echo $row['presentCount']; ?></td>
											<td><?php echo $row['excusesCount']; ?></td>
											<td><?php echo $row['absentCount']; ?></td>


											<td>
                                                <a href="lecturestudents.php?lec_code=<?php echo $row['lec_code'];?>" class="btn btn-primary" style="margin-left: 10px;margin-right: 10px;"><i class="fa fa-list"></i></a>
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
<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<body>
	<div class="container col-lg-11">
	<div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
<!--		--><?php //include 'include/child-tab.php';?>
		<div class="tab-content" id="myTabContent">	
			<div role="tabpanel">
				<div class="card">
                    <div class="card-header">
                        <h4>Lecture report</h4>
                    </div>


                    <div class="card-body">
						<div class="table-responsive">
							<table id="userList" class="table table-bordered table-hover table-striped">
								<thead class="thead-light">
								<tr>

                                    <th scope="col">Name</th>
                                    <th scope="col">Academic Number</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>

								</tr>
								</thead>
								<tbody>
									<?php
                                    $lec_code = $_GET['lec_code'];


                                    $m_query = "SELECT distinct
                                                   l.lec_code,
                                                   l.lec_date,
                                                   c.classroom_no,
                                                   c.subject_id,
                                                   (SELECT sbj_code FROM    tbl_subject WHERE    id = c.subject_id) sbj_code,
                                                   (SELECT       sbj_name    FROM  tbl_subject    WHERE id = c.subject_id) sbj_name,
                                                   s.student_id,
                                                   s.student_acadimic_no,
                                                   (SELECT std_name FROM tbl_student WHERE id = s.student_id) student_name,
                                                   CASE WHEN la.student_id IS NOT NULL THEN '1' ELSE '0' END AS present_flag
                                                FROM tbl_class_students s
                                                JOIN tbl_class c ON c.id = s.class_id
                                                JOIN tbl_lectures l ON  l.class_id = c.id
                                                LEFT JOIN tbl_lecture_dtl la 
                                                ON  s.student_id = la.student_id AND l.lec_code = la.lec_code
                                                WHERE l.lec_code = '".$lec_code."'";

                                    $employee = mysqli_query($conn, $m_query);

                                    while($row = mysqli_fetch_array($employee))
                                    { ?>
                                        <tr>

                                            <td><?php echo $row['student_name'] ?></td>
                                            <td><?php echo $row['student_acadimic_no'] ?></td>
											<td><?php echo $row['lec_date']; ?></td>


                                            <td>
                                                <?php
                                                if($row['present_flag']=="1"){?>
                                                    <span class="badge badge-success-lighten" style="color: lightgreen; background-color: #979797; padding: 8px; font-size: 15px">Present</span>
                                                <?php }

                                                else if($row['present_flag'] =="0"){?>
                                                    <span class="badge badge-dark-lighten" style="color: red; background-color: #979797; padding: 8px; font-size: 15px" >Absent</span>
                                                <?php }

                                                ?>
                                            </td>

											<td>
                                                <a href="studentinfo.php?id=<?php echo $row['student_id'];?>" class="btn btn-success" style="margin-left: 10px;margin-right: 10px;"><i class="fa fa-eye"></i></a>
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
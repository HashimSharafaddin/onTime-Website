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
                        <div class="row" style="justify-content: space-between; align-items: center; margin: 0;">
                            <h4><i class="fa fa-list-alt"></i> Lecture Attendance Report</h4>
                        </div>
                    </div>


                    <div class="card-body">
						<div class="table-responsive">
							<table id="userList" class="table table-bordered table-hover table-striped">
								<thead class="thead-light">
								<tr>
                                    <th scope="col"><i class="fa fa-user"></i> Name</th>
                                    <th scope="col"><i class="fa fa-id-card"></i> Academic Number</th>
                                    <th scope="col"><i class="fa fa-calendar"></i> Date</th>
                                    <th scope="col"><i class="fa fa-info-circle"></i> Status</th>
                                    <th scope="col"><i class="fa fa-cog"></i> Actions</th>
								</tr>
								</thead>
								<tbody>
									<?php
                                    $lec_code = $_GET['lec_code'];

                                    $m_query = "
                                    SELECT
                                        l.lec_code,
                                        l.lec_date,
                                        c.classroom_no,
                                        c.id AS c_id,
                                        c.subject_id,
                                        sbj.sbj_code,
                                        sbj.sbj_name,
                                        s.student_id,
                                        s.student_acadimic_no,
                                        std.std_name AS student_name,
                                        CASE
                                            WHEN la.student_id IS NULL THEN
                                                CASE
                                                    WHEN EXISTS (
                                                        SELECT 1
                                                        FROM tbl_excuses ex
                                                        WHERE ex.student_id = s.student_id
                                                          AND ex.lec_code = l.lec_code
                                                          AND ex.class_id = c.id
                                                          AND ex.approve_flag = 1
                                                    ) THEN '2'
                                                    ELSE '0'
                                                END
                                            ELSE '1'
                                        END AS present_flag
                                    FROM tbl_class_students s
                                    JOIN tbl_class c ON c.id = s.class_id
                                    JOIN tbl_lectures l ON l.class_id = c.id
                                    LEFT JOIN tbl_lecture_dtl la ON s.student_id = la.student_id AND l.lec_code = la.lec_code
                                    JOIN tbl_subject sbj ON c.subject_id = sbj.id
                                    JOIN tbl_student std ON s.student_id = std.id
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
                                                    <span class="badge badge-success-lighten">
                                                        <i class="fa fa-check-circle"></i> Present
                                                    </span>
                                                <?php }
                                                else if($row['present_flag'] =="2"){?>
                                                    <span class="badge badge-info-lighten">
                                                        <i class="fa fa-file-text"></i> Excused
                                                    </span>
                                                <?php }
                                                else if($row['present_flag'] =="0"){?>
                                                    <span class="badge badge-danger-lighten">
                                                        <i class="fa fa-times-circle"></i> Absent
                                                    </span>
                                                <?php }
                                                ?>
                                            </td>

											<td class="table-actions">
                                                <a href="studentreport.php?id=<?php echo $row['student_id'];?>" 
                                                   class="btn btn-primary btn-sm" 
                                                   title="View Student Report">
                                                    <i class="fa fa-eye"></i>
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
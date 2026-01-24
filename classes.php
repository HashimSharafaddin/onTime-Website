<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<?php include 'design/side_nav.php';?>

<body>

<!--ALTER TABLE tbl_class ADD COLUMN lecture_count int NOT NULL-->
<!--ALTER TABLE tbl_class_students ADD COLUMN is_active_flag int NOT NULL DEFAULT 1-->

<div class="mcontainer">

	<div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">

		<div class="tab-content" id="myTabContent">	
			<div role="tabpanel">
				<div class="card">

                    <div class="card-header">
                        <div class="row" style="justify-content: space-between; padding: 20px">
                            <h4><i class="fa fa-list"></i> Classes Management</h4>
                            <button onclick="window.location.href='classinfo.php'"  class="btn btn-primary">
                                <i class="fa fa-plus-circle"></i> Add Class
                            </button>
                        </div>

                    </div>



                    <?php
                    if (isset($_GET['id_class'])) {
                        $deleteNews = $_GET['id_class'];
                        $news_del = "DELETE FROM tbl_class_students WHERE class_id = '".$deleteNews."'";
                        $news_del = "DELETE FROM tbl_class WHERE id = '".$deleteNews."'";
                        $news_del_path = "SELECT * FROM tbl_class_students WHERE class_id = '".$deleteNews."'";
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
                                    <th scope="col"><i class="fa fa-book"></i> Subject</th>
                                    <th scope="col"><i class="fa fa-door-open"></i> Classroom</th>
                                    <th scope="col"><i class="fa fa-chalkboard-teacher"></i> Instructor</th>
                                    <th scope="col"><i class="fa fa-users"></i> No. of Students</th>
                                    <th scope="col"><i class="fa fa-calendar-week"></i> Days</th>
                                    <th scope="col"><i class="fa fa-calendar-alt"></i> Date</th>
                                    <th scope="col"><i class="fa fa-cog"></i> Actions</th>

								</tr>
								</thead>
								<tbody>
									<?php
                                    $employee = mysqli_query($conn, "SELECT s.*, sbj.id AS sbj_id, sbj_name, sbj_code, inst_name ,(SELECT COUNT(id) FROM tbl_class_students WHERE class_id = s.id) AS students_count 
                                                                            FROM tbl_class AS s 
                                                                            JOIN tbl_subject AS sbj ON sbj.id = s.subject_id 
                                                                            JOIN tbl_instructor AS i ON s.instructor_id = i.id ORDER BY s.id DESC;");

                                    while($row = mysqli_fetch_array($employee))
                                    { ?>
                                        <tr>

                                            <td><?php echo $row['id'] ?></td>
											<td><?php echo $row['sbj_name'] ?> (<?php echo $row['sbj_code'] ?>)</td>
											<td><?php echo $row['classroom_no']; ?></td>
											<td><?php echo $row['inst_name']; ?></td>
											<td><?php echo $row['students_count']; ?></td>
											<td><?php echo $row['days']; ?></td>
                                            <td><?php echo $row['from_date'] ?> - <?php echo $row['to_date'] ?></td>

											<td>
                                                <a href="classinfo.php?id=<?php echo $row['id'];?>" 
                                                   class="btn btn-success btn-sm" 
                                                   style="margin: 2px;"
                                                   title="Edit Class">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                <a href="classmembers.php?id=<?php echo $row['id'];?>" 
                                                   class="btn btn-primary btn-sm" 
                                                   style="margin: 2px;"
                                                   title="View Students">
                                                    <i class="fa fa-users"></i>
                                                </a>

                                                <a href="lectures.php?c_id=<?php echo $row['id'];?>" 
                                                   class="btn btn-info btn-sm" 
                                                   style="margin: 2px;"
                                                   title="View Lectures">
                                                    <i class="fa fa-list"></i>
                                                </a>

                                                <a href="?id_class=<?php echo $row['id'];?>" 
                                                   class="btn btn-danger btn-sm" 
                                                   style="margin: 2px;"
                                                   onclick="return confirm('Are you sure you want to delete this class?')"
                                                   title="Delete Class">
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
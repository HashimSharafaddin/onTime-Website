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
                            <h4>Classes</h4>
                            <button onclick="window.location.href='classinfo.php'"  class="btn btn-primary">Add Class</button>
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

                                    <th scope="col">#</th>
                                    <th scope="col">Subject</th>
                                    <th scope="col">Classroom</th>
                                    <th scope="col">Instructor</th>
                                    <th scope="col">No. of Students</th>
                                    <th scope="col">Days</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Action</th>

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
                                                <a href="classinfo.php?id=<?php echo $row['id'];?>" class="btn btn-success" style="margin-left: 10px;margin-right: 10px;"><i class="fa fa-edit" title="Edit"></i></a>

                                                <a href="classmembers.php?id=<?php echo $row['id'];?>" class="btn btn-primary" style="margin-left: 10px;margin-right: 10px;"><i class="fa fa-users" title="Students"></i></a>

                                                <a href="lectures.php?c_id=<?php echo $row['id'];?>" class="btn btn-primary" style="margin-left: 10px;margin-right: 10px; color: #9fd256"><i class="fa fa-list" title="Lectures"></i></a>

<!--                                                <a href="addstudentclass.php?id=--><?php //echo $row['id'];?><!--" class="btn btn-info" style="margin-left: 10px;margin-right: 10px;"><i class="fa fa-user-plus"  title="Add student"></i></a>-->

                                                <a href="?id_class=<?php echo $row['id'];?>" class="btn btn-danger" style="margin-left: 10px;margin-right: 10px;"
                                                   onclick="return confirm('Are you sure you want to delete this class?')"><i class="fa fa-trash" title="Delete"></i></a>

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
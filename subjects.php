<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>

<?php include 'design/side_nav.php';?>

<body>
 <div class="mcontainer">

	<div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
<!--		--><?php //include 'include/child-tab.php';?>
		<div class="tab-content" id="myTabContent">	
			<div role="tabpanel">
				<div class="card">


                    <div class="card-header">
                        <div class="row" style="justify-content: space-between; align-items: center; margin: 0;">
                            <h4><i class="fa fa-book"></i> Subjects Management</h4>
                            <button onclick="window.location.href='subjectdetails.php'"  class="btn btn-primary">
                                <i class="fa fa-plus-circle"></i> Add Subject
                            </button>
                        </div>
                    </div>



                    <div class="card-body">

                        <?php
                        if (isset($_GET['id_sbj'])) {
                            $deleteNews = $_GET['id_sbj'];
                            $news_del = "DELETE FROM tbl_subject WHERE id = '".$deleteNews."'";
                            $news_del_path = "SELECT * FROM tbl_class WHERE subject_id = '".$deleteNews."'";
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
                                    <th scope="col"><i class="fa fa-book"></i> Subject Name</th>
                                    <th scope="col"><i class="fa fa-code"></i> Subject Code</th>
                                    <th scope="col"><i class="fa fa-building"></i> College</th>
                                    <th scope="col"><i class="fa fa-graduation-cap"></i> Major</th>
                                    <th scope="col"><i class="fa fa-cog"></i> Actions</th>
								</tr>
								</thead>
								<tbody>
									<?php
                                    $employee = mysqli_query($conn, "SELECT s.*, m.id AS m_id, m_name, c_name  FROM tbl_subject AS s JOIN tbl_major AS m ON m.id = s.major_id  JOIN tbl_college AS c ON m.college_id = c.id ORDER BY s.id DESC;");

                                    while($row = mysqli_fetch_array($employee))
                                    { ?>
                                        <tr>

                                            <td><?php echo $row['id'] ?></td>
											<td><?php echo $row['sbj_name']?></td>
											<td><?php echo $row['sbj_code']; ?></td>
											<td><?php echo $row['c_name']; ?></td>
											<td><?php echo $row['m_name']; ?></td>

											<td class="table-actions">
                                                <a href="subjectdetails.php?id=<?php echo $row['id'];?>" 
                                                   class="btn btn-success btn-sm" 
                                                   title="Edit Subject">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a href="?id_sbj=<?php echo $row['id'];?>" 
                                                   class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Are you sure you want to delete this subject?')"
                                                   title="Delete Subject">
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
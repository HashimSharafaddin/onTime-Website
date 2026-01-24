<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<?php include 'include/connection.php';?>
<?php include 'utils/query.php';?>

<body>
	<div class="container col-lg-11">
	<div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
		<?php include 'include/child-tab.php';?>
		<div class="tab-content" id="myTabContent">	
			<div role="tabpanel">
				<div class="card">
					<div class="card-header">
						<h4><i class="fa fa-file-text"></i> Excuse Details</h4>
					</div>
					<div class="card-body">

                        <?php
                        $id = $_GET['id'];

                        $query = "
                                     SELECT e.*,  st.std_name AS student_name, lc.lec_date, sbj_name, sbj.sbj_code 
                                     FROM  tbl_excuses e
                                     JOIN tbl_class AS s ON e.class_id = s.id
                                     JOIN tbl_student AS st ON st.id = e.student_id
                                     JOIN tbl_lectures AS lc ON lc.id = e.lec_id
                                     JOIN tbl_subject AS sbj ON sbj.id = s.subject_id  
                                     WHERE  e.id = '".$id."';";


                        $ms = mysqli_query($conn, $query);
                        $result = mysqli_fetch_assoc($ms);

                        if (isset($_POST['submit'])) {

                            $name = $_POST['name'];
                            $college = $_POST['college'];
                            $approve_flag = $_POST['approve_flag'];
                            $from_date =date("Y-m-d H:i:s",strtotime($date1));
                            $to_date =date("Y-m-d H:i:s",strtotime($date2));

                            $user = $_SESSION['id'];

                            if (isset($_GET['id']) && !empty($_GET['id'])) { // update
                                $id = $_GET['id'];
                                $uquery = "UPDATE tbl_excuses SET approve_flag = '".$approve_flag."'
                                 WHERE id = '".$id."'";

                                if (mysqli_query($conn, $uquery)) {

                                    $limitCheckQuery = $absentLimitQuery . "WHERE student_id = '".$result['student_id']."' AND class_id = '".$result['class_id']."'";
                                    $limitCheckResult =  mysqli_fetch_assoc(mysqli_query($conn, $limitCheckQuery));
                                    if ($limitCheckResult){
                                        $stats = $limitCheckResult['is_active_status'];
                                        $std_id = $limitCheckResult['student_id'];
                                        $cls_id = $limitCheckResult['class_id'];
                                        $upd_query = "UPDATE tbl_class_students SET is_active_flag = '".$stats."' WHERE student_id = '".$std_id."' AND class_id = '".$cls_id."'";
                                        mysqli_query($conn, $upd_query);
                                    }
                            ?>
                            <script type="text/javascript">
                                // window.location.reload(true); // The 'true' argument forces a cache bypass
                                window.location = 'excusesList.php';
                            </script>
                            <?php

                        }
                            }
                        ?>

                            <?php
                        }
                        ?>




                        <form class="form" style="padding: 20px 15%;" role="form" method="post" enctype="multipart/form-data">



                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-user"></i> Student
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control"  readonly="true" name="student_name" value="<?php echo htmlspecialchars($result['student_name']);?>" >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-book"></i> Class
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control"  readonly="true" name="class" value="<?php echo htmlspecialchars($result['sbj_name']); ?> (<?php echo htmlspecialchars($result['sbj_code']);?>)" >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-calendar"></i> Lecture Date
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control"  readonly="true" name="lec_date" value="<?php echo htmlspecialchars($result['lec_date']);?>" >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-comment"></i> Reason of Excuse
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control"  readonly="true" name="reason_title" value="<?php echo htmlspecialchars($result['title']);?>" >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-align-left"></i> Description
								</label>
                                <div class="col-lg-9">
                                    <textarea class="form-control"  readonly="true" name="reason_desc" rows="3"><?php echo htmlspecialchars($result['body']);?></textarea>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-clock"></i> Add Date
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control"  readonly="true" name="create_date" value="<?php echo htmlspecialchars($result['create_date']);?>" >
                                </div>
                            </div>

                            <br>


                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-file-image"></i> Excuse Document
								</label>
                                <div class="col-lg-9">
                                    <?php include 'image/baseurl.php';?>
                                    <a href="<?php echo $image_path.$result['img_name'];?>" 
                                       id="example1" 
                                       title="<?php echo htmlspecialchars($result['img_name']); ?>" 
                                       target="_blank"
                                       class="d-inline-block">
                                        <img src="<?php echo $image_path.$result['img_name'];?>" 
                                             style="max-width: 300px; max-height: 300px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);" 
                                             id="myImg"
                                             alt="Excuse Document">
                                    </a>
                                </div>
                            </div>


                            <br>





                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-info-circle"></i> Status
								</label>
                                <div class="col-lg-9">
                                <select name="approve_flag" id="approve_flag" class="form-control select2-search" required>
                                    <option value="0" <?php if ($result['approve_flag'] == 0) echo 'selected'; ?>>New</option>
                                    <option value="1" <?php if ($result['approve_flag'] == 1) echo 'selected'; ?>>Approved</option>
                                    <option value="2" <?php if ($result['approve_flag'] == 2) echo 'selected'; ?>>Rejected</option>
                                </select>
                                </div>
                            </div>



							<div class="form-group row">
								<div class="col-lg-12 text-center" style="margin-top: 30px;">
                                    <button id="myButton" type="submit" name="submit" class="btn btn-primary">
										<i class="fa fa-save"></i> Update Status
									</button>
									<a href="excusesList.php" class="btn btn-secondary" style="margin-left: 10px;">
										<i class="fa fa-times"></i> Cancel
									</a>
                                </div>
							</div>


                        </form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php include 'include/footer.php';?>
</body>
</html>
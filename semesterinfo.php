<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<?php include 'include/connection.php';?>



<body>
	<div class="container col-lg-11">
	<div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
		<?php include 'include/child-tab.php';?>
		<div class="tab-content" id="myTabContent">	
			<div role="tabpanel">
				<div class="card">
					<div class="card-header">
						<h4>Semester Info</h4>
					</div>
					<div class="card-body">

                        <?php
                        $id = $_GET['id'];
                        $query = "SELECT * FROM tbl_semester WHERE id = '".$id."'";
                        $ms = mysqli_query($conn, $query);
                        $result = mysqli_fetch_assoc($ms);

                        if (isset($_POST['submit'])) {

                            $s_name = $_POST['s_name'];
                            $date1 = $_POST['fromdate'];
                            $date2 = $_POST['todate'];
                            $from_date =date("Y-m-d H:i:s",strtotime($date1));
                            $to_date =date("Y-m-d H:i:s",strtotime($date2));


                            $user = $_SESSION['id'];

                            if (isset($_GET['id']) && !empty($_GET['id'])) { // update
//                                $id = $_GET['id'];
//                                $query = "UPDATE tbl_semester SET days = '".$days."', from_date = '".$from_date."',
//                                 to_date = '".$to_date."', from_time = '".$from_time."', to_time = '".$to_time."',
//                                 classroom_no = '".$classroom."', subject_id = '".$subject."', instructor_id = '".$instructor."'
//                                 WHERE id = '".$id."'";
                            }
                            else {// add new

                                $query = "INSERT INTO tbl_semester (name, from_date, to_date, status_flag, current_flag)
                                        VALUES ('".$s_name."', '".$from_date."', '".$to_date."','1','1')";
                            }

                            mysqli_query($conn, $query);
                            ?>
                            <script type="text/javascript">window.location = 'semesters.php';</script>
                            <?php
                        }
                        ?>


                        <form class="form" style="padding-right: 20%;padding-left: 20%;" role="form" method="post" enctype="multipart/form-data">



                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">Name</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="s_name" value="<?php echo $result['s_name'];?>" required>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">From date</label>
                                <div class="col-lg-9">
                                    <input class="form-control" type="date" dataformatas="mm-dd-yyyy" id="from_date" name="fromdate"
                                           value="<?php echo $result['from_date'];?>"
                                           required><br>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">To date</label>
                                <div class="col-lg-9">
                                    <input class="form-control" type="date" dataformatas="mm-dd-yyyy" id="to_date" name="todate"
                                           value="<?php echo $result['to_date'];?>"
                                           required><br>
                                </div>
                            </div>



							<div class="form-group row">
								<div class="col-lg-12 text-center">
                                    <button id="myButton" type="submit" name="submit" class="btn btn-primary" value="Save">Save</button>
                                </div>
							</div>



                        </form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php //include 'include/footer.php';?>
</body>
</html>
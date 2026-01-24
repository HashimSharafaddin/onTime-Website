<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<?php include 'include/connection.php';?>

<style>
    input:where(.chip[type="checkbox"]) {
        --color: #6c6;
        font-size: 1rem;
        appearance: none;
        position: relative;

        padding: 0.5em 1.5em; /* Adjusted padding for text */
        border: 1px solid #0004;
        border-radius: 100em;
        overflow: hidden;
        margin: 10px;
        display: inline-block;

    &::after {
         content: attr(value);
         white-space: pre;
         line-height: 1;
         position: relative;
         padding-left: 1.5em; /* Optional: Add space specifically for the text */
     }

    &::before {
         content: "";
         display: inline-block;
         width: 0.95em;
         aspect-ratio: 1;
         background-position: -200% -2em, 2em -200%, 50% 50%;
         background-size: 1em 0.125em, 0.125em 1em;
         background-repeat: no-repeat;
         background-color: cornflowerblue;
         border-radius: 50%;
         position: absolute;
         top: 50%;
         left: 1.125em;
         translate: -50% -50%;
         rotate: 45deg;
         transition: width 0.25s, background-position 0.5s;
     }

    &.grow, &.bounce {
    &::before {
         background-position: 50% 50%, 50% 50%, 50% 50%;
         background-size: 0 0, 0 0;
         transition: width 0.25s, background-size 0.5s;
     }
    }

    &.bounce {
    &::before {
         transition-timing-function: ease-in-out, cubic-bezier(0.75, 0, 0.5, 2);
     }
    }

    &:checked {
    &::before {
         width: 300%;
         background-position: 50% 50%, 50% 50%, 50% 50%;
         background-size: 1em 0.125em, 0.125em 1em;
     }
    }
}

@media print {
input:where(.chip[type="checkbox"]) {
&, &::before, &::after {
-webkit-print-color-adjust: exact;
print-color-adjust: exact;
}
}
}

@media (prefers-reduced-motion) {
input:where(.chip[type="checkbox"]) {
&, &::before, &::after {
transition: none !important;
}
}
}





/* DEMO - START */
body {
margin: 0;
min-height: 100vh;
display: flex;
align-items: center;
justify-content: center;
flex-wrap: wrap;
flex-direction: row;
gap: 3em;
font-family: Roboto, Helvetica, Arial, sans-serif;
}

fieldset {
border-color: #0000;

legend {
color: #666696;
font-weight: 500;
}
}

</style>


<body>
	<div class="container col-lg-11">
	<div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
		<?php include 'include/child-tab.php';?>
		<div class="tab-content" id="myTabContent">	
			<div role="tabpanel">
				<div class="card">
					<div class="card-header">
						<h4><i class="fa fa-list"></i> Class Information</h4>
					</div>
					<div class="card-body">

                        <?php
                        $id = $_GET['id'];
                        $query = "SELECT * FROM tbl_class WHERE id = '".$id."'";
                        $ms = mysqli_query($conn, $query);
                        $result = mysqli_fetch_assoc($ms);

                        if (isset($_POST['submit'])) {

                            $name = $_POST['name'];
                            $college = $_POST['college'];
                            $instructor = $_POST['instructor'];
                            $subject = $_POST['subject'];
                            $classroom = $_POST['classroom'];
                            $lec_count = $_POST['lec_count'];
                            $date1 = $_POST['fromdate'];
                            $date2 = $_POST['todate'];
                            $from_time = $_POST['fromtime'];
                            $to_time = $_POST['totime'];
                            $from_date =date("Y-m-d H:i:s",strtotime($date1));
                            $to_date =date("Y-m-d H:i:s",strtotime($date2));
                            $days = isset($_POST['checkedItems']) ? $_POST['checkedItems'] : '';

                            $user = $_SESSION['id'];

                            if (isset($_GET['id']) && !empty($_GET['id'])) { // update
                                $id = $_GET['id'];
                                $query = "UPDATE tbl_class SET days = '".$days."', from_date = '".$from_date."',
                                 to_date = '".$to_date."', from_time = '".$from_time."', to_time = '".$to_time."',
                                 classroom_no = '".$classroom."', lecture_count = '".$lec_count."', subject_id = '".$subject."', instructor_id = '".$instructor."'
                                 WHERE id = '".$id."'";
                            }
                            else {// add new

                                $query = "INSERT INTO tbl_class (days, from_date, to_date, from_time, to_time, classroom_no, lecture_count, subject_id, instructor_id ) 
                                        VALUES ('".$days."', '".$from_date."', '".$to_date."','".$from_time."', '".$to_time."', '".$classroom."', '".$lec_count."',  '".$subject."', '".$instructor."')";
                            }

                            mysqli_query($conn, $query);
                            ?>
                            <script type="text/javascript">window.location = 'classes.php';</script>
                            <?php
                        }
                        ?>


                        <form class="form" style="padding: 20px 15%;" role="form" method="post" enctype="multipart/form-data">

<!--                            <div class="form-group row">-->
<!--								<label class="col-lg-3 col-form-label form-control-label">Semester</label>-->
<!--								<div class="col-lg-9">-->
<!--									--><?php
//										include 'include/connection.php';
//										$cat_que = "SELECT * FROM tbl_semester";
//										$cat_sel = mysqli_query($conn, $cat_que);
//										$cat_sel_equals = mysqli_query($conn, $cat_que);
//										$data_name = mysqli_fetch_assoc($cat_sel_equals);
//									?>
<!--									<select name="subject" class="form-control" required>-->
<!--										--><?php //while ($data = mysqli_fetch_assoc($cat_sel)) {
//											if ($data['id'] == $result['subject_id']) {?>
<!--												<option selected="--><?php //echo $result['subject_id'];?><!--" value="--><?php //echo $data['id'];?><!--">-->
<!--													--><?php //echo $data['name'];?>
<!--												</option>-->
<!--											--><?php //} else { ?>
<!--												<option value="--><?php //echo $data['id'];?><!--">-->
<!--													--><?php //echo $data['name'];?>
<!--												</option>-->
<!--											}-->
<!--										--><?php //}} ?>
<!--									</select>-->
<!--								</div>-->
<!--							</div>-->




                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-check-circle"></i> Is Completed
								</label>
                                <div class="col-lg-9">
                                    <input type="checkbox" name="done_flag" 
                                           value="<?php echo $result['done_flag']; ?>"
                                           <?php echo $result['done_flag'] == 1 ? 'checked' : ''; ?>>
                                </div>
                            </div>


                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-book"></i> Subject
								</label>
								<div class="col-lg-9">
									<?php
										include 'include/connection.php';
										$cat_que = "SELECT * FROM tbl_subject";
										$cat_sel = mysqli_query($conn, $cat_que);
										$cat_sel_equals = mysqli_query($conn, $cat_que);
										$data_name = mysqli_fetch_assoc($cat_sel_equals);
									?>
									<select name="subject" class="form-control select2-search" required>
										<option value="">Select a Subject</option>
										<?php while ($data = mysqli_fetch_assoc($cat_sel)) {
											if ($data['id'] == $result['subject_id']) {?>
												<option selected value="<?php echo $data['id'];?>">
													<?php echo htmlspecialchars($data['sbj_name']); ?> (<?php echo htmlspecialchars($data['sbj_code']); ?>)
												</option>
											<?php } else { ?>
												<option value="<?php echo $data['id'];?>">
													<?php echo htmlspecialchars($data['sbj_name']); ?> (<?php echo htmlspecialchars($data['sbj_code']); ?>)
												</option>
											}
										<?php }} ?>
									</select>
								</div>
							</div>


                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-chalkboard-teacher"></i> Instructor
								</label>
								<div class="col-lg-9">
									<?php
										include 'include/connection.php';
										$cat_que = "SELECT * FROM tbl_instructor";
										$cat_sel = mysqli_query($conn, $cat_que);
										$cat_sel_equals = mysqli_query($conn, $cat_que);
										$data_name = mysqli_fetch_assoc($cat_sel_equals);
									?>
									<select name="instructor" class="form-control select2-search" required>
										<option value="">Select an Instructor</option>
										<?php while ($data = mysqli_fetch_assoc($cat_sel)) {
											if ($data['id'] == $result['instructor_id']) {?>
												<option selected value="<?php echo $data['id'];?>">
													<?php echo htmlspecialchars($data['inst_name']); ?> (<?php echo htmlspecialchars($data['emp_no']); ?>)
												</option>
											<?php }
                                            else { ?>
												<option value="<?php echo $data['id'];?>">
													<?php echo htmlspecialchars($data['inst_name']); ?> (<?php echo htmlspecialchars($data['emp_no']); ?>)
												</option>
											}
										<?php }} ?>
									</select>
								</div>
							</div>


                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-door-open"></i> Classroom
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="classroom" value="<?php echo htmlspecialchars($result['classroom_no']);?>" required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-list-ol"></i> Number of Lectures
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" type="number" name="lec_count" value="<?php echo htmlspecialchars($result['lecture_count']);?>" required min="1">
                                </div>
                            </div>



                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-calendar-alt"></i> From Date
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" type="date" id="from_date" name="fromdate"
                                           value="<?php echo $result['from_date'];?>"
                                           required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-calendar-alt"></i> To Date
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" type="date" id="to_date" name="todate"
                                           value="<?php echo $result['to_date'];?>"
                                           required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-clock"></i> From Time
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" type="time" id="from_time" name="fromtime"
                                           value="<?php echo $result['from_time'];?>"
                                           required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-clock"></i> To Time
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" type="time" id="to_time" name="totime"
                                           value="<?php echo $result['to_time'];?>"
                                           required>
                                </div>
                            </div>





                            <div class="form-group row" style="align-items: center; margin: 20px 0;">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-calendar-week"></i> Select Days
								</label>
                                <div class="col-lg-9">

<!--                                <form id="myForm">-->

                                <fieldset style="margin-right: 10px; margin-left: 50px;">




                                    <?php
                                    // Array of all days and their corresponding values
                                    $days = [
                                        "Saturday" => "SAT",
                                        "Sunday" => "SUN",
                                        "Monday" => "MON",
                                        "Tuesday" => "TUE",
                                        "Wednesday" => "WED",
                                        "Thursday" => "THU",
                                    ];
                                    ?>

                                    <div class="checkbox-container">
                                        <?php
                                        foreach ($days as $label => $value) {
                                            $isChecked = strpos($result['days'], $value) !== false ? 'checked' : '';
                                            echo "<input name='days' type=\"checkbox\" class=\"chip grow\" role=\"switch\" value=\"$label\" aria-label=\"$label\" style=\"padding: 10px\" $isChecked />";
                                        }
                                        ?>
                                    </div>
                                </fieldset>
                                </div>
                            </div>

                            <input type="hidden" name="checkedItems" id="checkedItems" value="<?php echo $result['days'];?>">



							<div class="form-group row">
								<div class="col-lg-12 text-center" style="margin-top: 30px;">
                                    <button id="myButton" type="submit" name="submit" class="btn btn-primary">
										<i class="fa fa-save"></i> Save Class
									</button>
									<a href="classes.php" class="btn btn-secondary" style="margin-left: 10px;">
										<i class="fa fa-times"></i> Cancel
									</a>
                                </div>
							</div>

                            <script>
                                const dayAbbreviations = {
                                    Saturday: "SAT",
                                    Sunday: "SUN",
                                    Monday: "MON",
                                    Tuesday: "TUE",
                                    Wednesday: "WED",
                                    Thursday: "THU",
                                    Friday: "FRI"
                                };

                                function getCheckedItems() {
                                    const checkboxes = document.querySelectorAll('input[type="checkbox"]:checked');
                                    const checkedItems = Array.from(checkboxes).map(checkbox => dayAbbreviations[checkbox.value] || checkbox.value);
                                    return checkedItems.join('-');
                                }

                                document.getElementById("myButton").addEventListener("click", function () {
                                    const checkedItems = getCheckedItems();
                                    console.log(checkedItems); // Debugging
                                });

                                const checkboxes = document.querySelectorAll('input[type="checkbox"]');
                                checkboxes.forEach(checkbox => {
                                    checkbox.addEventListener("change", function () {
                                        document.getElementById('checkedItems').value = getCheckedItems();
                                    });
                                });

                            </script>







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
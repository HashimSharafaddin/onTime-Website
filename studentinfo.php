<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>


<body>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>

<style>
    /* Basic Modal Styling */
    .modal {
        display: none; /* Hidden by default */
        position: fixed; /* Stay in place */
        z-index: 1; /* Sit on top */
        left: 0;
        top: 0;
        width: 100%; /* Full width */
        height: 100%; /* Full height */
        overflow: auto; /* Enable scroll if needed */
        background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
    }

    .modal-content {
        background-color: #fefefe;
        margin: 15% auto; /* 15% from the top and centered */
        padding: 20px;
        border: 1px solid #888;
        width: 80%; /* Could be more or less, depending on screen size */
    }

    .close-button {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close-button:hover,
    .close-button:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }

    #attendanceTableContainer {
        overflow-x: auto; /* Enable horizontal scroll for large tables */
    }

    .attendance-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .attendance-table th, .attendance-table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    .attendance-table th {
        background-color: #f2f2f2;
    }
</style>


<div class="container col-lg-11">
    <div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
        <?php include 'include/child-tab.php';?>
        <div class="tab-content" id="myTabContent">
			<div role="tabpanel">
				<div class="card">
					<div class="card-header">
						<h4>Student Info</h4>
					</div>
					<div class="card-body">


                        <?php
                        $id = $_GET['id'];
                        $query = "SELECT * FROM tbl_student WHERE id = '".$id."'";
                        $ms = mysqli_query($conn, $query);
                        $result = mysqli_fetch_assoc($ms);

                        if (isset($_POST['submit'])) {

                            $name = $_POST['name'];
                            $college = $_POST['college'];
                            $emp_no = $_POST['acadimic_no'];
                            $major = $_POST['major'];
                            $password = $_POST['password'];
                            $user = $_SESSION['id'];

                            if (isset($_GET['id']) && !empty($_GET['id'])) { // update
                                $id = $_GET['id'];
                                $query = "UPDATE tbl_student SET std_name = '".$name."', acadimic_no = '".$emp_no."' WHERE id = '".$id."'";
                            }
                            else {// add new

                                $query = "INSERT INTO tbl_student (std_name, acadimic_no,  password, college_id,  major_id, created_user ) 
                                        VALUES ('".$name."', '".$emp_no."', '".$password."','".$college."', '".$major."', '".$user."')";
                            }

                            mysqli_query($conn, $query);
                            ?>
                            <script type="text/javascript">window.location = 'students.php';</script>
                            <?php
                        }
                        ?>

                        <form class="form" style="padding-right: 20%;padding-left: 20%;" role="form" method="post" enctype="multipart/form-data">






                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">name</label>
								<div class="col-lg-9">
									<input class="form-control" name="name" value="<?php echo $result['std_name'];?>" required>
								</div>
							</div>


                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">Academic Number</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="acadimic_no" value="<?php echo $result['acadimic_no'];?>" >
                                </div>
                            </div>


                            <?php
                            $id = isset($_GET['id']) ? $_GET['id'] : null;
                            $hideStyle = $id ? 'style="display:none;"' : '';
                            $hideReports = $id ?  'style="margin-top: 40px; justify-content: center "' : 'style="display:none;"';
                            ?>
                            <div class="form-group row" <?php echo $hideStyle; ?>>
                                <label class="col-lg-3 col-form-label form-control-label">Password</label>
                                <div class="col-lg-9">
                                    <input class="form-control" name="password" value="<?php echo $result['password'];?>" required>
                                </div>
                            </div>


                            <?php
                            $id = isset($_GET['id']) ? $_GET['id'] : null;
                            $college_required = $id ? '' : 'required';
                            ?>

                            <div class="form-group row" <?php echo $hideStyle; ?>>
                                <label class="col-lg-3 col-form-label form-control-label">College</label>
                                <div class="col-lg-9">
                                    <?php
                                    include 'include/connection.php';
                                    $cat_que = "SELECT * FROM tbl_college";
                                    $cat_sel = mysqli_query($conn, $cat_que);
                                    $selectedCollegeId = isset($result['college_id']) ? $result['college_id'] : null;
                                    ?>
                                    <select name="college" id="collegeSelect" class="form-control"
                                        <?php echo $college_required; ?>
                                    >
                                        <option value="">Select a College</option>
                                        <?php while ($data = mysqli_fetch_assoc($cat_sel)) { ?>
                                            <option value="<?php echo $data['id']; ?>"
                                                <?php echo $data['id'] == $selectedCollegeId ? 'selected' : ''; ?>
                                            >
                                                <?php echo $data['c_name']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>


                            <div class="form-group row" <?php echo $hideStyle; ?>>
                                <label class="col-lg-3 col-form-label form-control-label">Major</label>
                                <div class="col-lg-9">
                                    <select name="major" id="majorSelect" class="form-control"
                                    <?php echo $college_required; ?>
                                        <option value="">Select a Major</option>
                                    </select>
                                </div>
                            </div>

                            <script>
                                document.getElementById('collegeSelect').addEventListener('change', function () {
                                    const collegeId = this.value;
                                    const majorSelect = document.getElementById('majorSelect');
                                    if (collegeId) {
                                        fetch(`get_majors.php?college_id=${collegeId}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                // Clear current options
                                                majorSelect.innerHTML = '<option value="">Select a Major</option>';

                                                // Populate new options
                                                data.forEach(major => {
                                                    const option = document.createElement('option');
                                                    option.value = major.id;
                                                    option.textContent = major.m_name;
                                                    majorSelect.appendChild(option);
                                                });
                                            })
                                            .catch(error => {
                                                console.error('Error fetching majors:', error);
                                            });
                                    } else {
                                        // Clear the majors if no college is selected
                                        majorSelect.innerHTML = '<option value="">Select a Major</option>';
                                    }
                                });
                            </script>

                            <div class="form-group row">
								<div class="col-lg-12 text-center">
									<input type="submit" name="submit" class="btn btn-primary" value="Save">
								</div>
							</div>





<!--////////////////////////////////////////////////////////////////////////////////////////////////////////////-->


                            <div  <?php echo $hideReports; ?> >
                                <h2>Report</h2>

                                <div class="form-group row" style="margin-top: 40px;" >
<!--                                    <label class="col-lg-3 col-form-label form-control-label">Semester</label>-->
<!--                                <div class="col-lg-9">-->
<!--                                    --><?php
//                                    include 'include/connection.php';
//                                    $cat_que = "SELECT * FROM tbl_semester";
//                                    $cat_sel = mysqli_query($conn, $cat_que);
//                                    $cat_sel_equals = mysqli_query($conn, $cat_que);
//                                    $data_name = mysqli_fetch_assoc($cat_sel_equals);
//                                    ?>
<!--                                    <select name="subject" class="form-control" required>-->
<!--                                        --><?php //while ($data = mysqli_fetch_assoc($cat_sel)) {
//                                            if ($data['id'] == $result['subject_id']) {?>
<!--                                                <option selected="--><?php //echo $result['subject_id'];?><!--" value="--><?php //echo $data['id'];?><!--">-->
<!--                                                    --><?php //echo $data['name'];?>
<!--                                                </option>-->
<!--                                            --><?php //} else { ?>
<!--                                                <option value="--><?php //echo $data['id'];?><!--">-->
<!--                                                    --><?php //echo $data['name'];?>
<!--                                                </option>-->
<!--                                                }-->
<!--                                            --><?php //}} ?>
<!--                                    </select>-->
<!--                                </div>-->



                                <div  style="margin-top: 40px;">
                                    <div style="display: flex; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); grid-gap: 20px; width: 100%;">



                                        <?php
                                        include 'include/connection.php';
                                        $id = $_GET['id'];

                                        // Query
                                        $sql = "SELECT * FROM (
                             SELECT
                                 s.student_id,
                                 s.student_acadimic_no,
                                 st.std_name AS student_name,
                                 c.id AS class_id,
                                 c.subject_id,
                                 sbj.sbj_code,
                                 sbj.sbj_name,
                                 COUNT(CASE WHEN la.student_id IS NOT NULL THEN 1 END) AS present_count,
                                 COUNT(CASE WHEN la.student_id IS NULL THEN 1 END) AS absent_count
                             FROM tbl_class_students s
                             JOIN tbl_class c ON c.id = s.class_id
                             JOIN tbl_lectures l ON l.class_id = c.id
                             LEFT JOIN tbl_lecture_dtl la ON la.student_id = s.student_id AND la.lec_code = l.lec_code
                             JOIN tbl_student st ON st.id = s.student_id
                             JOIN tbl_subject sbj ON sbj.id = c.subject_id
                             GROUP BY
                                 s.student_id,
                                 s.student_acadimic_no,
                                 st.std_name,
                                 c.id,
                                 c.subject_id,
                                 sbj.sbj_code,
                                 sbj.sbj_name
                         ) AS sub
                         WHERE student_id = '".$id."'
                        ORDER BY student_id, class_id";

                                        $ms = mysqli_query($conn, $sql);
                                        $chartData = [];
                                        $canvasElements = "";
                                        $chartIndex = 1;

                                        while ($row = mysqli_fetch_array($ms)) {
                                            $chartId = "chart" . $chartIndex++;
                                            $subjectNameCode = $row['sbj_name'] . " (" . $row['sbj_code'] . ")";

                                            // Create canvas element with data attributes for modal
                                            $canvasElements .= "<canvas id='$chartId'
                                                                   style='max-width: 400px; margin: 0 10px; cursor: pointer;'
                                                                   data-class-id='" . $row['class_id'] . "'
                                                                   data-student-id='" . $row['student_id'] . "'
                                                                   data-subject-name='" . $row['sbj_name'] . "'
                                                                   data-subject-code='" . $row['sbj_code'] . "'
                                                                   onclick='openAttendanceModal(this)'></canvas>\n";
                                            // Prepare chart data for JS
                                            $chartData[] = [
                                                "id" => $chartId,
                                                "title" => $row['sbj_name'] . " (" . $row['sbj_code'] . ")",
                                                "xValues" => ["Present", "Absent"],
                                                "yValues" => [(int)$row['present_count'], (int)$row['absent_count']],
                                                "barColors" => ["#4caf50", "#f44336"],
                                            ];
                                        }
                                        ?>
                                        <?= $canvasElements ?>


                                        <div id="attendanceModal" class="modal">
                                            <div class="modal-content">
                                                <span class="close-button" onclick="closeAttendanceModal()">&times;</span>
                                                <h3>Attendance Details</h3>
                                                <h5 id="modal-subject-title"></h5>
                                                <div id="attendanceTableContainer">
                                                </div>
                                            </div>
                                        </div>


                                        <script>
                                            // Chart data from PHP
                                            const chartData = <?= json_encode($chartData) ?>;
                                            const modal = document.getElementById("attendanceModal");
                                            const modalSubjectTitle = document.getElementById("modal-subject-title");
                                            const attendanceTableContainer = document.getElementById("attendanceTableContainer");

                                            // Render all charts
                                            chartData.forEach((chartInfo) => {
                                                const chartCtx = document.getElementById(chartInfo.id);
                                                new Chart(chartCtx, {
                                                    type: "pie",
                                                    data: {
                                                        labels: chartInfo.xValues,
                                                        datasets: [{
                                                            backgroundColor: chartInfo.barColors,
                                                            data: chartInfo.yValues
                                                        }]
                                                    },
                                                    options: {
                                                        title: {
                                                            display: true,
                                                            text: chartInfo.title
                                                        },
                                                        onClick: function(event, elements) {
                                                            if (elements.length > 0) {
                                                                const chartElement = this.chart.canvas;
                                                                openAttendanceModal(chartElement);
                                                            }
                                                        }
                                                    }
                                                });
                                            });

                                            function openAttendanceModal(canvas) {
                                                const classId = canvas.dataset.classId;
                                                const studentId = canvas.dataset.studentId;
                                                const subjectName = canvas.dataset.subjectName;
                                                const subjectCode = canvas.dataset.subjectCode;

                                                modalSubjectTitle.textContent = `${subjectName} (${subjectCode})`;
                                                loadAttendanceDetails(studentId, classId);
                                                modal.style.display = "block";
                                            }

                                            function closeAttendanceModal() {
                                                modal.style.display = "none";
                                                attendanceTableContainer.innerHTML = ""; // Clear previous table
                                            }

                                            function loadAttendanceDetails(studentId, classId) {
                                                fetch(`utils/get_attendance_details.php?student_id=${studentId}&class_id=${classId}`)
                                                    .then(response => response.text())
                                                    .then(data => {
                                                        attendanceTableContainer.innerHTML = data;
                                                    })
                                                    .catch(error => {
                                                        console.error("Error fetching attendance details:", error);
                                                        attendanceTableContainer.innerHTML = "<p>Error loading attendance details.</p>";
                                                    });
                                            }

                                            // Close modal if user clicks outside
                                            window.onclick = function(event) {
                                                if (event.target == modal) closeAttendanceModal();
                                            }
                                        </script>

                                    </div>
                                </div>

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
<!--</html>-->
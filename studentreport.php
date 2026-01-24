<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<?php include 'include/security.php';?>
<?php include 'include/db_helper.php';?>

<?php
$studentReportQuery = "SELECT * FROM (   
                                                    SELECT
                                                        s.student_id,
                                                        s.student_acadimic_no,
                                                        st.std_name AS student_name,
                                                        c.id AS class_id,
                                                        c.subject_id,
                                                        c.lecture_count,
                                                        sbj.sbj_code,
                                                        sbj.sbj_name,
                                                        SUM(CASE
                                                            WHEN la.student_id IS NOT NULL THEN 1
                                                            WHEN EXISTS (
                                                                SELECT 1
                                                                FROM tbl_excuses ex
                                                                WHERE ex.student_id = s.student_id
                                                                  AND ex.lec_code = l.lec_code
                                                                  AND ex.approve_flag = 1
                                                            ) THEN 0 -- Not absent if there's an approved excuse
                                                            ELSE 0 -- Not present in this case, so doesn't contribute to present_count
                                                        END) AS present_count,
                                                        SUM(CASE
                                                            WHEN la.student_id IS NULL AND NOT EXISTS (
                                                                SELECT 1
                                                                FROM tbl_excuses ex
                                                                WHERE ex.student_id = s.student_id
                                                                  AND ex.lec_code = l.lec_code
                                                                  AND ex.approve_flag = 1
                                                            ) THEN 1
                                                            ELSE 0
                                                        END) AS absent_count,
                                                        SUM(CASE
                                                            WHEN EXISTS (
                                                              SELECT 1  FROM tbl_excuses ex
                                                              WHERE ex.student_id = s.student_id  AND ex.lec_code = l.lec_code  AND ex.approve_flag = 1
                                                            ) THEN 1
                                                            ELSE 0
                                                        END) AS excuse_count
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
                                                             ) AS sub ";
?>


<style>


</style>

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




    .box {
        float: left;
        height: 20px;
        width: 50px;
        margin-bottom: 15px;

        /*border: 1px solid black;*/
        clear: both;
    }

    .remain {
        background-color: #0000CD;
        /*background-color: red;*/
        margin-left: 15px;
        margin-right: 15px;
    }
    .absent {
        background-color: red;
        margin-left: 15px;
        margin-right: 15px;

    }
    .present {
        background-color: #4caf50;
        margin-left: 15px;
        margin-right: 15px;
    }
    .excuse {
        margin-left: 15px;
        margin-right: 15px;
        background-color: #4B0082;
    }


</style>


<div class="container col-lg-11">
    <div class="mx-auto col-sm-12 main-section" id="myTab" role="tablist">
        <?php include 'include/child-tab.php';?>
        <div class="tab-content" id="myTabContent">
			<div role="tabpanel">
				<div class="card">
					<div class="card-header">
						<h4><i class="fa fa-file-text"></i> Student Attendance Report</h4>
					</div>
					<div class="card-body">


                        <?php
                        $id = isset($_GET['id']) ? sanitizeInt($_GET['id']) : 0;
                        if(!$id) {
                            header("Location: students.php");
                            exit;
                        }
                        
                        $query = "SELECT s.*, c.c_name , m.m_name
                                    FROM tbl_student s
                                    JOIN tbl_college c ON c.id = s.college_id
                                    JOIN tbl_major m ON m.id = s.major_id 
                                    WHERE s.id = ?";
                        $result = dbFetchOne($conn, $query, array($id));
                        
                        if(!$result) {
                            header("Location: students.php");
                            exit;
                        }
                        ?>

                        <form class="form" style="padding-right: 20%;padding-left: 20%;" role="form"  enctype="multipart/form-data">



                            <div class="form-group row">
								<label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-user"></i> Name
								</label>
								<div class="col-lg-9">
									<input class="form-control"  readonly="true" name="name" value="<?php echo htmlspecialchars($result['std_name']);?>" required>
								</div>
							</div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-id-card"></i> Academic Number
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" readonly="true" name="acadimic_no" value="<?php echo htmlspecialchars($result['acadimic_no']);?>" >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-building"></i> College
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" readonly="true" name="College" value="<?php echo htmlspecialchars($result['c_name']);?>" >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label form-control-label">
									<i class="fa fa-graduation-cap"></i> Major
								</label>
                                <div class="col-lg-9">
                                    <input class="form-control" readonly="true" name="Major" value="<?php echo htmlspecialchars($result['m_name']);?>" >
                                </div>
                            </div>






                            <?php
                            $id = isset($_GET['id']) ? $_GET['id'] : null;
                            $college_required = $id ? '' : 'required';
                            ?>



<!--////////////////////////////////////////////////////////////////////////////////////////////////////////////-->


                            <div   style="margin-top: 40px" >
                                <h2>Report</h2>

<!--                                <div class="form-group row" style="margin-top: 40px;" >-->
<!---->
<!--                                    <div><div class='box remain'></div>Remaining Lectures</div>-->
<!--                                    <br>-->
<!--                                    <div><div class='box present'></div>Present</div>-->
<!--                                    <br>-->
<!--                                    <div><div class='box absent'></div>Absent</div>-->
<!--                                    <br>-->
<!--                                    <div><div class='box excuse'></div>Excuse</div>-->
<!---->
<!---->
<!---->
<!---->
<!--                                </div>-->
<!--                               -->




                                <div class="form-group row" style="margin-top: 40px;" >


                                <div  style="margin-top: 20px;">
                                    <div style="display: flex; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); grid-gap: 20px; width: 100%;">


                                        <?php
                                        $id = sanitizeInt($_GET['id']);

                                        // Query - Note: This complex query needs to be handled carefully with prepared statements
                                        // For now, we'll use a modified approach
                                        $sql = $studentReportQuery . " WHERE student_id = ? ORDER BY student_id, class_id";
                                        
                                        // Since the query is complex, we'll need to build it differently
                                        // For now, let's use a direct query but with parameter binding where possible
                                        $reportQuery = "
                                            SELECT
                                                s.student_id,
                                                s.student_acadimic_no,
                                                st.std_name AS student_name,
                                                c.id AS class_id,
                                                c.subject_id,
                                                c.lecture_count,
                                                sbj.sbj_code,
                                                sbj.sbj_name,
                                                COALESCE(SUM(CASE
                                                    WHEN la.student_id IS NOT NULL THEN 1
                                                    WHEN EXISTS (
                                                        SELECT 1
                                                        FROM tbl_excuses ex
                                                        WHERE ex.student_id = s.student_id
                                                          AND ex.lec_code = l.lec_code
                                                          AND ex.approve_flag = 1
                                                    ) THEN 0
                                                    ELSE 0
                                                END), 0) AS present_count,
                                                COALESCE(SUM(CASE
                                                    WHEN la.student_id IS NULL AND NOT EXISTS (
                                                        SELECT 1
                                                        FROM tbl_excuses ex
                                                        WHERE ex.student_id = s.student_id
                                                          AND ex.lec_code = l.lec_code
                                                          AND ex.approve_flag = 1
                                                    ) THEN 1
                                                    ELSE 0
                                                END), 0) AS absent_count,
                                                COALESCE(SUM(CASE
                                                    WHEN EXISTS (
                                                      SELECT 1  FROM tbl_excuses ex
                                                      WHERE ex.student_id = s.student_id  AND ex.lec_code = l.lec_code  AND ex.approve_flag = 1
                                                    ) THEN 1
                                                    ELSE 0
                                                END), 0) AS excuse_count
                                            FROM tbl_class_students s
                                            JOIN tbl_class c ON c.id = s.class_id
                                            JOIN tbl_lectures l ON l.class_id = c.id
                                            LEFT JOIN tbl_lecture_dtl la ON la.student_id = s.student_id AND la.lec_code = l.lec_code
                                            JOIN tbl_student st ON st.id = s.student_id
                                            JOIN tbl_subject sbj ON sbj.id = c.subject_id
                                            WHERE s.student_id = ?
                                            GROUP BY
                                                s.student_id,
                                                s.student_acadimic_no,
                                                st.std_name,
                                                c.id,
                                                c.subject_id,
                                                sbj.sbj_code,
                                                sbj.sbj_name
                                            ORDER BY student_id, class_id";

                                        $rows = dbFetchAll($conn, $reportQuery, array($id));
                                        $chartData = [];
                                        $canvasElements = "";
                                        $chartIndex = 1;

                                        foreach ($rows as $row) {
                                            $chartId = "chart" . $chartIndex++;
                                            $subjectNameCode = htmlspecialchars($row['sbj_name']) . " (" . htmlspecialchars($row['sbj_code']) . ")";

                                            // Create canvas element with data attributes for modal
                                            $canvasElements .= "<canvas id='$chartId'
                                                                   style='max-width: 400px; margin: 0 10px; cursor: pointer;'
                                                                   data-class-id='" . (int)$row['class_id'] . "'
                                                                   data-student-id='" . (int)$row['student_id'] . "'
                                                                   data-subject-name='" . htmlspecialchars($row['sbj_name'], ENT_QUOTES) . "'
                                                                   data-subject-code='" . htmlspecialchars($row['sbj_code'], ENT_QUOTES) . "'
                                                                   onclick='openAttendanceModal(this)'></canvas>\n";
                                            
                                            $totalLectures = (int)$row['lecture_count'];
                                            $presentCount = (int)$row['present_count'];
                                            $absentCount = (int)$row['absent_count'];
                                            $excuseCount = (int)$row['excuse_count'];
                                            $remain_lectures = max(0, $totalLectures - ($presentCount + $absentCount + $excuseCount));
                                            
                                            // Calculate attendance percentage
                                            $attendance_perc = $totalLectures > 0 ? round(($presentCount / $totalLectures) * 100, 2) : 0;
                                            
                                            $chartData[] = [
                                                "id" => $chartId,
                                                "title" => $row['sbj_name'] . " (" . $row['sbj_code'] . ")",
                                                "xValues" => ["Present", "Absent", "Excuse", "Remaining"],
                                                "yValues" => [$presentCount, $absentCount, $excuseCount, $remain_lectures],
                                                "barColors" => ["#4caf50", "#f44336", "#4B0082", "#0000CD"],
                                                "attendancePercent" => $attendance_perc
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
                                                            text: chartInfo.title + " - " + chartInfo.attendancePercent + "% Attendance",
                                                            fontSize: 14,
                                                            fontStyle: 'bold'
                                                        },
                                                        legend: {
                                                            display: true,
                                                            position: 'bottom'
                                                        },
                                                        tooltips: {
                                                            callbacks: {
                                                                label: function(tooltipItem, data) {
                                                                    const label = data.labels[tooltipItem.index];
                                                                    const value = data.datasets[0].data[tooltipItem.index];
                                                                    const total = data.datasets[0].data.reduce((a, b) => a + b, 0);
                                                                    const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                                                    return label + ': ' + value + ' (' + percentage + '%)';
                                                                }
                                                            }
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

</body>
<!--</html>-->
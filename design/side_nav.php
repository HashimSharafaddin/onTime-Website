<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<?php include 'image/baseurl.php';?>



<div class="nav">


    <nav>
        <div class="logo">
            <div class="logo-image">
                <a href="home.php">
                    <img src="http://localhost/smartAttendance/assets/img/app_icon.png" alt="" width="170" height="250">
                </a>

            </div>
        </div>


        <div class="menu-items">
            <ul class="navLinks">


                <li class="navList" data-page="home">
                    <a href="home.php">
                        <ion-icon name="home-outline"></ion-icon>
                        <span class="links">Dashboard</span>
                    </a>
                </li>



                <li class="navList" data-page="collegelist">
                    <a href="collegelist.php">
                        <ion-icon name="business-outline"></ion-icon>
                        <span class="links">Colleges</span>
                    </a>
                </li>







                <li class="navList" data-page="majorslist">
                    <a href="majorslist.php">
<!--                        <ion-icon name="list-outline"></ion-icon>-->
                        <ion-icon name="school-outline"></ion-icon>

                        <span class="links">Majors</span>
                    </a>
                </li>




                <li class="navList" data-page="instructorlist">
                    <a href="instructorlist.php">
                        <ion-icon name="people-outline"></ion-icon>

                        <span class="links">Instructors</span>
                    </a>
                </li>



                <li class="navList" data-page="students">
                    <a href="students.php">
                        <ion-icon name="person-outline"></ion-icon>
                        <span class="links">Students</span>
                    </a>
                </li>




                <li class="navList" data-page="subjects">
                    <a href="subjects.php">
                        <ion-icon name="book-outline"></ion-icon>
                        <span class="links">Subjects</span>
                    </a>
                </li>



                <li class="navList" data-page="classes">
                    <a href="classes.php">
                        <ion-icon name="list-outline"></ion-icon>
                        <span class="links">Classes</span>
                    </a>
                </li>






            </ul>



            <ul class="bottom-link" style="margin-bottom: 40px;">
<!--                <li>-->
<!--                    <a href="#">-->
<!--                        <ion-icon name="person-circle-outline"></ion-icon>-->
<!--                        <span class="links">Profile</span>-->
<!--                    </a>-->
<!--                </li>-->
                <li>
                    <a href="include/logout.php">
                        <ion-icon name="log-out-outline"></ion-icon>
                        <span class="links">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>









    <script>
        function setActiveLink(page) {
            document.querySelectorAll(".navList").forEach(el => el.classList.remove('active'));
            const activeLink = document.querySelector(`.navList[data-page="${page}"]`);
            if (activeLink) {
                activeLink.classList.add('active');
            }
        }

        // Get the current page from the URL
        const pathParts = window.location.pathname.split("/");
        let currentPage = pathParts[pathParts.length - 1]; // Get the last part of the path
        currentPage = currentPage.split(".")[0]; // Remove the file extension

        // Set active link on page load
        setActiveLink(currentPage);

        document.querySelectorAll(".navList").forEach(function(element) {
            element.addEventListener('click', function(event) {
                event.preventDefault();
                const clickedPage = this.dataset.page; // Get the data-page value
                setActiveLink(clickedPage);
                var index = Array.from(this.parentNode.children).indexOf(this);
                document.querySelectorAll(".data-table").forEach(function(table) {
                    table.style.display = 'none';
                });
                var tables = document.querySelectorAll(".data-table");
                if (tables.length > index) {
                    tables[index].style.display = 'block';
                }
                if (this.querySelector('a').getAttribute('href') !== '#analytics') {
                    window.location.href = this.querySelector('a').getAttribute('href');
                }

            });
        });
    </script>




    <!-- Sources for icons -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</div>

<?php include 'include/header.php';?>
<?php include 'include/demo.php';?>
<?php include 'image/baseurl.php';?>



<div class="nav">


    <nav>
        <div class="logo">
     
            <div class="logo-image">
                <a href="home.php">
                    <img src="assets/img/app_icon.png" alt="" width="150" height="220">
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



<!--                <li class="navList has-submenu" data-page="academics">-->
<!--                    <a href="academics">-->
<!--                        <ion-icon name="book-outline"></ion-icon>-->
<!--                        <span class="links">Academics</span>-->
<!--                        <ion-icon name="chevron-down-outline" class="submenu-arrow"></ion-icon>-->
<!--                    </a>-->
<!--                    <ul class="submenu">-->
<!--                        <li><a href="collegelist.php">Colleges</a></li>-->
<!---->
<!--                        <li class="navList"  data-page="semesters">-->
<!--                            <a href="semesters.php">-->
<!--                                <ion-icon name="business-outline"></ion-icon>-->
<!--                                <span class="links">Semesters</span>-->
<!--                            </a>-->
<!--                        </li>-->
<!--                    </ul>-->
<!--                </li>-->



<!--                <li class="navList" data-page="semesters">-->
<!--                    <a href="semesters.php">-->
<!--                        <ion-icon name="business-outline"></ion-icon>-->
<!--                        <span class="links">Semesters</span>-->
<!--                    </a>-->
<!--                </li>-->







                <li class="navList" data-page="majorslist">
                    <a href="majorslist.php">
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

                <li class="navList" data-page="excuseslist">
                    <a href="excuseslist.php">
                        <ion-icon name="document-outline"></ion-icon>
                        <span class="links">Excuses</span>
                    </a>
                </li>





            </ul>



            <ul class="bottom-link" style="margin-bottom: 40px;">
                <li>
                    <a href="include/logout.php" style="color: #ff6b6b;">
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

        document.querySelectorAll(".navList > a").forEach(function(anchor) { // Target the direct links inside .navList
            anchor.addEventListener('click', function(event) {
                event.preventDefault();
                const parentLi = this.parentNode; // Get the parent .navList

                if (parentLi.classList.contains('has-submenu')) {

                    // event.preventDefault();
                    parentLi.classList.toggle('active'); // Toggle submenu visibility
                }

                else {
                    const clickedPage = parentLi.dataset.page;
                    setActiveLink(clickedPage); // Set active class on the clicked link's parent

                    var index = Array.from(parentLi.parentNode.children).indexOf(parentLi);
                    document.querySelectorAll(".data-table").forEach(function(table) {
                        table.style.display = 'none';
                    });
                    var tables = document.querySelectorAll(".data-table");
                    if (tables.length > index) {
                        tables[index].style.display = 'block';
                    }
                    if (this.getAttribute('href') !== '#analytics') {
                        window.location.href = this.getAttribute('href');
                    }
                }
            });
        });


        document.querySelectorAll(".navList.has-submenu .submenu a").forEach(function(subAnchor) {
            subAnchor.addEventListener('click', function(event) {
                // Optional: collapse submenu if needed
                const parentNavList = this.closest('.navList.has-submenu');
                if (parentNavList) {
                    parentNavList.classList.remove('active');
                }

                const clickedPage = this.closest('li').dataset.page;
                if (clickedPage) {
                    setActiveLink(clickedPage);
                }

                // Optional: hide all data tables and show corresponding one
                const index = Array.from(document.querySelector('.navLinks').children).indexOf(parentNavList);
                document.querySelectorAll(".data-table").forEach(function(table) {
                    table.style.display = 'none';
                });

                const tables = document.querySelectorAll(".data-table");
                if (tables.length > index) {
                    tables[index].style.display = 'block';
                }

                // Allow navigation to the href
                window.location.href = this.getAttribute('href');
            });
        });

        // document.querySelectorAll(".navList.has-submenu .submenu a").forEach(function(subAnchor) {
        //     subAnchor.addEventListener('click', function(event) {
        //         // event.preventDefault();
        //         const parentLiHasSubmenu = this.parentNode.parentNode.parentNode; // Get the main .navList.has-submenu
        //         parentLiHasSubmenu.classList.remove('active'); // Collapse the submenu
        //
        //         const clickedPage = this.parentNode.dataset.page; // Get data-page from the submenu item's li
        //         setActiveLink(clickedPage);
        //
        //         var index = Array.from(parentLiHasSubmenu.parentNode.children).indexOf(parentLiHasSubmenu);
        //         document.querySelectorAll(".data-table").forEach(function(table) {
        //             table.style.display = 'none';
        //         });
        //         var tables = document.querySelectorAll(".data-table");
        //         if (tables.length > index) {
        //             tables[index].style.display = 'block';
        //         }
        //         window.location.href = this.getAttribute('href');
        //     });
        // });
    </script>














    <!---->
<!--    <script>-->
<!--        function setActiveLink(page) {-->
<!--            document.querySelectorAll(".navList").forEach(el => el.classList.remove('active'));-->
<!--            const activeLink = document.querySelector(`.navList[data-page="${page}"]`);-->
<!--            if (activeLink) {-->
<!--                activeLink.classList.add('active');-->
<!--            }-->
<!--        }-->
<!---->
<!--        // Get the current page from the URL-->
<!--        const pathParts = window.location.pathname.split("/");-->
<!--        let currentPage = pathParts[pathParts.length - 1]; // Get the last part of the path-->
<!--        currentPage = currentPage.split(".")[0]; // Remove the file extension-->
<!---->
<!--        // Set active link on page load-->
<!--        setActiveLink(currentPage);-->
<!---->
<!--        document.querySelectorAll(".navList").forEach(function(element) {-->
<!--            element.addEventListener('click', function(event) {-->
<!--                event.preventDefault();-->
<!--                const clickedPage = this.dataset.page; // Get the data-page value-->
<!---->
<!--                // const clickedPage = this.dataset.page;-->
<!--                const hasSubmenu = this.classList.contains('has-submenu');-->
<!---->
<!--                if (hasSubmenu) {-->
<!--                    event.preventDefault(); // Prevent default link behavior-->
<!--                    this.classList.toggle('active'); // Toggle the 'active' class-->
<!--                }-->
<!--                else {-->
<!---->
<!--                    // setActiveLink(clickedPage);-->
<!--                    var index = Array.from(this.parentNode.children).indexOf(this);-->
<!--                    document.querySelectorAll(".data-table").forEach(function(table) {-->
<!--                        table.style.display = 'none';-->
<!--                    });-->
<!--                    var tables = document.querySelectorAll(".data-table");-->
<!--                    if (tables.length > index) {-->
<!--                        tables[index].style.display = 'block';-->
<!--                    }-->
<!--                    if (this.querySelector('a').getAttribute('href') !== '#analytics') {-->
<!--                        window.location.href = this.querySelector('a').getAttribute('href');-->
<!--                    }-->
<!--                }-->
<!--            });-->
<!--        });-->
<!--    </script>-->




    <!-- Sources for icons -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</div>

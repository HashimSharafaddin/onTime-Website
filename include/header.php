<?php include 'connection.php';?>
<?php include 'sessions.php';?>
<!DOCTYPE html>
<html lang="en" xmlns:th="http://www.thymeleaf.org">
<head>
	<title>On Time attendance</title>
	<!-- Favicon -->
	<link rel="icon" type="image/png" href="assets/img/app_icon.png">
	<link rel="apple-touch-icon" href="assets/img/app_icon.png">
	<!-- jQuery (single, full build) -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
	<!-- Popper + Bootstrap JS -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.8/css/solid.css">
	<script src="https://use.fontawesome.com/releases/v5.0.7/js/all.js"></script>
	<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.1/css/bootstrap.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css">
	<link href="assets/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
	<link rel="stylesheet" href="assets/css/bootstrap-fileupload.min.css" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css" />
	<link rel="stylesheet" type="text/css" href="assets/css/styles.css"/>
	<link rel="stylesheet" type="text/css" href="assets/css/custom.css"/>
	<!-- Select2 CSS -->
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />



	<script type="text/javascript">
	    $(document).ready(function() {
	        //Asegurate que el id que le diste a la tabla sea igual al texto despues del simbolo #
	        $('#userList').DataTable();
	    } );
	</script>
	<script type="text/javascript">
	    $(document).ready(function() {
	        //Asegurate que el id que le diste a la tabla sea igual al texto despues del simbolo #
	        $('#userList1').DataTable();
	    } );
	</script>
	<script src="assets/ckeditor/ckeditor.js"></script>
	<script>
		$(document).ready(() => {
		let url = location.href.replace(/\/$/, "");

		if (location.hash) {
			const hash = url.split("#");
			$('#myTab a[href="#'+hash[1]+'"]').tab("show");
			url = location.href.replace(/\/#/, "#");
			history.replaceState(null, null, url);
			setTimeout(() => {
			$(window).scrollTop(0);
			}, 400);
		}

		//$('a[data-toggle="tab"]').on("click", function() { this is conflict with jquery, because have type "click"
		//$('a[data-toggle="tab"]').click(function() { this is not conflict because "click" globar function

		$('a[data-toggle="tab"]').click(function() {
			let newUrl;
			const hash = $(this).attr("href");
			if(hash == "#home") {
			newUrl = url.split("#")[0];
			} else {
			newUrl = url.split("#")[0] + hash;
			}
			newUrl += "/";
			history.replaceState(null, null, newUrl);
		});
		});




	</script>



	<style type="text/css">


        input[type="file"] {
            display: block;
        }
	.imageThumb {
	  max-height: 75px;
	  border: 2px solid;
	  padding: 1px;
	  width: 110px;
	  height: 110px
	  cursor: pointer;
	}
	.pip {
	  display: inline-block;
	  margin: 10px 10px 0 0;
	}
	.remove {
	  display: block;
	  background: #007BFF;
	  border: 1px solid black;
	  color: white;
	  text-align: center;
	  cursor: pointer;
	}

	.remove:hover {
	  background: #DC3545;
	  color: white;
	}

/*///////////////////////////////////////////////////////////////////////////////////////////////*/
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;

    }

    body {
        width: 100%;
        background-color: #e6f2ff;
        font-family: 'Poppins', sans-serif;
    }


    nav {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: 250px;
        background-color: #1891d1;
        padding: 10px 0 10px 10px;
    }


      nav .logo {
          display: flex;
          align-items: center;

      }

      nav .logo-image {
          width: 100px;
          height: 100px;
      }

      nav .logo-image img {
          width: auto;
          height: 140px;
          object-fit: cover;
          padding-left: 58px;
          margin-top: 5px;
          margin-bottom: 5px;
      }


      nav .menu-items {
        margin-top: 65px;
        display: flex;
        flex-direction: column;
        height: calc(100vh - 150px);
        justify-content: space-between;
    }

    nav .menu-items li {
        list-style: none;
    }

    nav .menu-items li a {
        display: flex;
        align-items: center;
        height: 50px;
        text-decoration: none;
    }



    nav .menu-items li.active a {
        border-top-left-radius: 25px;
        border-bottom-left-radius: 25px;
        position: relative;
    }

    nav .menu-items li a ion-icon {
        color: white;
        font-size: 24px;
        min-width: 45px;
        transition: transform 0.2s ease;
    }
    
    nav .menu-items li a:hover ion-icon {
        transform: scale(1.1);
    }

    nav .menu-items li a .links {
        font-size: 18px;
        color: white;
        transition: padding-left 0.2s ease;
    }
    
    nav .menu-items li a:hover .links {
        padding-left: 5px;
    }
    
    nav .menu-items li a {
        transition: background-color 0.2s ease;
    }
    
    nav .menu-items li a:hover {
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
    }

    nav .menu-items li.active a {
        background-color: #e6f2ff;
    }

    nav .menu-items li.active a:before {
        content: '';
        position: absolute;
        width: 40px;
        height: 40px;
        right: 0;
        top: -40px;
        border-radius: 50%;
        box-shadow: 20px 20px #e6f2ff;
        pointer-events: none;
    }

    nav .menu-items li.active a:after {
        content: '';
        position: absolute;
        width: 40px;
        height: 40px;
        right: 0;
        bottom: -40px;
        border-radius: 50%;
        box-shadow: 20px -20px #e6f2ff;
        pointer-events: none;
    }


    nav .menu-items li.active a .links {
        color: #1891d1;
        font-weight: 600;
    }

    nav .menu-items li.active a ion-icon {
        color: #1891d1;
        transform: scale(1.1);
    }


        /*.nav nav .menu-items .navLinks li.has-submenu {*/
        /*    position: relative; !* To position the submenu absolutely *!*/
        /*}*/

        /*.nav nav .menu-items .navLinks li.has-submenu > a {*/
        /*    display: flex;*/
        /*    align-items: center;*/
        /*    justify-content: space-between; !* To push the arrow to the right *!*/
        /*}*/

        /*.nav nav .menu-items .navLinks li.has-submenu > a .submenu-arrow {*/
        /*    transition: transform 0.3s ease; !* For smooth arrow rotation *!*/
        /*}*/

        /*.nav nav .menu-items .navLinks li.has-submenu.active > a .submenu-arrow {*/
        /*    transform: rotate(-90deg); !* Rotate arrow when submenu is open *!*/
        /*}*/

        /*.nav nav .menu-items .navLinks li.has-submenu .submenu {*/
        /*    display: none; !* Initially hide the submenu *!*/
        /*    position: absolute;*/
        /*    top: 100%; !* Position below the parent link *!*/
        /*    left: 0;*/
        /*    !*background-color: #f0f0f0; !* Adjust as needed *!*!*/
        /*    width: 100%; !* Make it the same width as the parent *!*/
        /*    z-index: 10; !* Ensure it's above other content *!*/
        /*    border-radius: 0 0 5px 5px; !* Optional rounded corners *!*/
        /*    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); !* Optional shadow *!*/
        /*    padding: 10px 0;*/
        /*}*/

        .nav nav .menu-items .navLinks li.has-submenu .submenu li a {
            padding: 8px 20px;
            display: block;
            text-decoration: none;
            color: #333; /* Adjust as needed */
            overflow: hidden;
            transition: background-color 0.2s ease;
        }

        /*.nav nav .menu-items .navLinks li.has-submenu .submenu li a:hover {*/
        /*    background-color: #e0e0e0; !* Hover effect *!*/
        /*}*/

        /*.nav nav .menu-items .navLinks li.has-submenu.active .submenu {*/
        /*    display: block; !* Show submenu when parent is active *!*/
        /*}*/





        .nav nav .menu-items .navLinks li.has-submenu .submenu {
            display: none; /* Initially hidden */
            /* ... other submenu styles ... */
        }

        .nav nav .menu-items .navLinks li.has-submenu.active .submenu {
            display: block; /* Shown when parent has 'active' class */

        }

      .dashboard {
          /*position: relative;*/
          overflow: auto;
          display: flex; /* Ensures flexbox behavior */
          flex-direction: column; /* Stack elements vertically */
          align-items: flex-start; /* Align content at the start horizontally */
          justify-content: flex-start; /* Align content at the start vertically */
          /*left: 250px;*/
          /*width: calc(100% - 250px);*/
          /* min-height: 100vh;*/
          background-color: #e6f2ff;
          padding: 15px;
          /*box-sizing: border-box; !* Ensure padding is included in the width *!*/
      }

      .mcontainer {
          position: relative;
          left: 250px;
          width: calc(100% - 250px);
          min-height:     90vh;
          background-color: #e6f2ff;
          padding: 15px 15px 15px 15px;
          font-family: Helvetica, Arial, sans-serif;

      }

      .top-bar {
          position: relative;
          left: 250px;
          width: calc(100% - 250px);
          overflow: visible;
          /*min-height:     10vh;*/
          background-color: blue;
          padding: 15px 15px 15px 15px;
          font-family: Helvetica, Arial, sans-serif;

      }


    .mcontainer .title {
        display: flex;
        align-items: center;
        margin: 60px 0 30px;
    }

    .mcontainer .title ion-icon {
        width: 35px;
        height: 35px;
        padding: 5px;
        background-color: #1d64c2;
        color: White;
        border-radius: 6px;
    }

    .mcontainer .title .text {
        font-size: 44px;
        font-weight: 500;
        color: #002960;
        margin-left: 10px;
    }


    .mcontainer .title {
        display: flex;
        align-items: center;
        margin: 60px 0 30px;
    }

    .mcontainer .title ion-icon {
        width: 35px;
        height: 35px;
        padding: 5px;
        background-color: #1d64c2;
        color: White;
        border-radius: 6px;
    }

    .mcontainer .title .text {
        font-size: 44px;
        font-weight: 500;
        color: #002960;
        margin-left: 10px;
    }

    .mcontainer .boxes {
        display: flex;
        justify-content: space-between;
        margin-top: 25px;
        margin-bottom: 25px;
        /*bottom: 0;*/
        align-items: start;

    }

    .mcontainer .boxes .box {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: calc(100%/3 - 40px);
        padding: 20px 20px;
        border-radius: 10px;
        background-color: #9cdef5;
    }

    .boxes .box ion-icon {
        font-size: 45px;
        color: black;
        margin: 10px;
    }

    .boxes .box .text {
        font-size: 18px;
        font-weight: 500;
        color: black;
    }

    .boxes .box .number {
        font-size: 50px;
        font-weight: 500;
        color: black;
    }

    .boxes .box.box1 {
        background-color: #ffd39a;
    }

    .boxes .box.box2 {
        background-color: #c1d5a4;
    }

    .boxes .box.box3 {
        background-color: #E2D9FF;
    }

    .boxes .box.box4 {
        background-color: #99BEBC;
    }

    .mcontainer .table-design{
        padding: 0px 20px 40px 70px;
        background-color: black;
    }

    .mcontainer .activity {
        width: 90%;
        font-size: 18px;
        color: #333;
        margin-top: 20px;
    }

    .mcontainer .activity thead tr th{
        text-align: left;
        padding-bottom: 20px;
        font-size: 20px;
    }

    .mcontainer .activity tbody tr td{
        color: #333;
        white-space: nowrap;
        padding: 4px;
    }

    .mcontainer .activity tbody tr td a.delete-btn{
        color: #000;
        text-decoration: none;
    }

    .mcontainer .activity tbody tr.odd{
        background-color: #ceecf6;

    }


    /* Add user */
    .addUser {
        font-family: Helvetica, Arial, sans-serif;
        margin: 10px 0% 50px;
    }

    .center{
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .addUser-field input[type="text"],
    .addUser-field input[type="email"],
    .addUser-field input[type="date"],
    .addUser-field input[type="tel"],
    .addUser-field textarea,
    .addUser-field input[type="password"],
    .editForm input[type="text"],
    .editForm select{
        padding: 15px;
        margin-bottom: 10px;
        border: 1px solid gray;
        border-radius: 10px;
        width: 80%;
        font-size: 16px;
    }
    .addUser-field input[type="radio"]{
        margin-top: 11px;
        margin-left: 10px;
    }

    .addUser-field label {
        display: inline-block;
        margin-left: 5px;
        color: rgb(79, 79, 79);
        font-size: 16px;
    }

    .addUser fieldset {
        border-radius: 10px;
        padding: 20px 40px 20px 40px;
    }

    .addUser-field input[type="submit"]{
        width: 300px;
        padding: 10px;
        background-color: #1d64c2;
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 18px;
        margin-top: 30px;
        margin-bottom: 20px;
    }

    .editForm input[type="submit"]{
        width: 300px;
        padding: 10px;
        background-color: #1d64c2;
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 18px;
        margin-top: 10px;
        margin-bottom: 20px;
    }

    .addUser .inline-input{
        display: flex;
        flex-direction: row;

    }

    .addUser .inline-input .inputs{
        margin-left: 5%;
        width: 50%;
    }

    .addUser-field input[type="checkbox"]{
        margin: 12px 0px 12px 10%;
    }

    .addUser .Address{
        width: 107.5%;
        margin: 0px 5% 10px;
    }

    .addUser span{
        font-family: Helvetica, Arial, sans-serif;
        padding: 20px 0px 30px;

    }




    </style>
</head>
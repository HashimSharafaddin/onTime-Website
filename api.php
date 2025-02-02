<?php
////
////echo 'Hello, this is PHP.'
////
////?>
<!---->
<?php
//	include 'include/connection.php';
//	include 'image/baseurl.php';
//	include 'action/time.php';
//	define('img_content', $image_content);
//	define('img_chapter', $image_chapter);
//	define('img_author', $image_author);
//
//	function responseApi($course, $queLec){
//
//		$lecture = [];
//
//		foreach ($queLec as $key => $value) {
//
//			$lecture[$key]['lec_id'] = $value['lec_id'];
//			$lecture[$key]['cl_id'] = $value['cl_id'];
//			$lecture[$key]['title_chapter'] = $value['title_chapter'];
//			$lecture[$key]['file_chapter'] = img_chapter.$value['cl_id'].'/'.$value['file_chapter'];
//			$lecture[$key]['image_chapter'] = img_chapter.$value['cl_id'].'/'.$value['image_chapter'];
//		}
//
//		$courses['id_course'] = $course['id_packs'];
//		$courses['name'] = $course['name'];
//		$courses['author'] = $course['name_author'];
//		$courses['status'] = $course['status'];
//		$courses['image_author'] = img_author.$course['image_author'];
//		$courses['short_desc_author'] = $course['short_desc_author'];
//		$courses['desc_author'] = $course['desc_author'];
//		$courses['photo_manga'] = img_content.$course['photo_course'];
//        $courses['is_booked_flag'] = $course['is_booked_flag'];
//		$courses['shortdes'] = $course['shortdes'];
//		$courses['description'] = $course['description'];
//		$courses['lecture'] = $lecture;
//
//		return $courses;
//
//	}
//
//	if (isset($_GET['popular'])) {
//
//		$query1 = "SELECT * FROM tbl_course JOIN tbl_author ON tbl_course.author = tbl_author.id_author JOIN tbl_category ON tbl_course.category = tbl_category.cat_id WHERE status = 1 ORDER BY tbl_course.id_packs DESC LIMIT 5";
//
//		$sql1 = mysqli_query($conn, $query1);
//		$name = array();
//
//		while ($course = mysqli_fetch_assoc($sql1)) {
//
//			$queLec = mysqli_query($conn, "SELECT * FROM tbl_course_lecture WHERE cl_id = '".$course['id_packs']."' ORDER BY tbl_course_lecture.lec_id ASC");
//
//			$data = responseApi($course, $queLec);
//
//			array_push($name, $data);
//		}
//
//		$head = array('manga'=> $name);
//
//		header( 'Content-Type: application/json' );
//		echo $val= str_replace('\\/', '/', json_encode($head,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die($val);
//
//	}else if (isset($_GET['all_popular'])) {
//
//		$query1 = "SELECT * FROM tbl_course JOIN tbl_author ON tbl_course.author = tbl_author.id_author JOIN tbl_category ON tbl_course.category = tbl_category.cat_id WHERE tbl_course.status = 1 ORDER BY tbl_course.views DESC";
//
//		$sql1 = mysqli_query($conn, $query1);
//
//		$androidStore = $result['authentication'];
//		$iosStore = $result['your_website'];
//		$name = array();
//
//		while ($course = mysqli_fetch_assoc($sql1)) {
//
//			$queLec = mysqli_query($conn, "SELECT * FROM tbl_course_lecture WHERE cl_id = '".$course['id_packs']."' ORDER BY tbl_course_lecture.lec_id ASC");
//
//			$data = responseApi($course, $queLec);
//
//			array_push($name, $data);
//		}
//
//		$head = array('manga'=> $name);
//
//		header( 'Content-Type: application/json; charset=utf-8' );
//		echo $val= str_replace('\\/', '/', json_encode($head,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//	}
//
//
//    else if (isset($_GET['ebook_by_cat'])) {
//
//		$id = $_GET['ebook_by_cat'];
//
//		$query1 = "SELECT * FROM tbl_course JOIN tbl_author ON tbl_course.author = tbl_author.id_author JOIN tbl_category ON tbl_course.category = tbl_category.cat_id WHERE tbl_course.status = 1 AND tbl_course.category = '".$id."' ORDER BY tbl_course.views DESC";
//
//		$sql1 = mysqli_query($conn, $query1);
//
//		$name = array();
//
//		while ($course = mysqli_fetch_assoc($sql1)) {
//
//			$queLec = mysqli_query($conn, "SELECT * FROM tbl_course_lecture WHERE cl_id = '".$course['id_packs']."' ORDER BY tbl_course_lecture.lec_id ASC");
//
//			$data = responseApi($course, $queLec);
//
//			array_push($name, $data);
//		}
//
//		$head = array('manga'=> $name);
//
//		header( 'Content-Type: application/json; charset=utf-8' );
//		echo $val= str_replace('\\/', '/', json_encode($head,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//	}else if (isset($_GET['coming'])) {
//		$query1 = "SELECT * FROM tbl_course JOIN tbl_author ON tbl_course.author = tbl_author.id_author JOIN tbl_category ON tbl_course.category = tbl_category.cat_id WHERE tbl_course.status = 0 ORDER BY tbl_course.id_packs DESC";
//
//		$sql1 = mysqli_query($conn, $query1);
//
//		$androidStore = $result['authentication'];
//		$iosStore = $result['your_website'];
//		$name = array();
//
//		while ($course = mysqli_fetch_assoc($sql1)) {
//
//			$queLec = mysqli_query($conn, "SELECT * FROM tbl_course_lecture WHERE cl_id = '".$course['id_packs']."' ORDER BY tbl_course_lecture.lec_id ASC");
//
//			$lecture = [];
//
//			foreach ($queLec as $key => $value) {
//
//				$lecture[$key]['lec_id'] = $value['lec_id'];
//				$lecture[$key]['cl_id'] = $value['cl_id'];
//				$lecture[$key]['title_chapter'] = $value['title_chapter'];
//				$lecture[$key]['file_chapter'] = $course_pack.$value['cl_id'].'/'.$value['file_chapter'];
//				$lecture[$key]['image_chapter'] = $course_pack.$value['cl_id'].'/'.$value['image_chapter'];
//			}
//
//			$courses['id_course'] = $course['id_packs'];
//			$courses['name'] = $course['name'];
//			$courses['author'] = $course['name_author'];
//			$courses['status'] = $course['status'];
//			$courses['image_author'] = $image_author.$course['image_author'];
//			$courses['short_desc_author'] = $course['short_desc_author'];
//			$courses['desc_author'] = $course['desc_author'];
//			$courses['photo_manga'] = $image_pack.$course['photo_course'];
//			$courses['shortdes'] = $course['shortdes'];
//			$courses['description'] = $course['description'];
//			$courses['lecture'] = $lecture;
//
//			array_push($name, $courses);
//		}
//
//		$head = array(
//			'authentication'=>$androidStore,
//			'website'=>$iosStore,
//			'course'=>$name);
//
//		header( 'Content-Type: application/json; charset=utf-8' );
//	    echo $val= str_replace('\\/', '/', json_encode($head,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//	}else if (isset($_GET['latest'])) {
//		$query1 = "SELECT * FROM tbl_course JOIN tbl_author ON tbl_course.author = tbl_author.id_author JOIN tbl_category ON tbl_course.category = tbl_category.cat_id WHERE tbl_course.status = 1 ORDER BY tbl_course.id_packs DESC LIMIT 7";
//
//		$sql1 = mysqli_query($conn, $query1);
//
//		$androidStore = $result['authentication'];
//		$iosStore = $result['your_website'];
//		$name = array();
//
//		while ($course = mysqli_fetch_assoc($sql1)) {
//
//			$queLec = mysqli_query($conn, "SELECT * FROM tbl_course_lecture WHERE cl_id = '".$course['id_packs']."' ORDER BY tbl_course_lecture.lec_id ASC");
//
//			$data = responseApi($course, $queLec);
//
//			array_push($name, $data);
//		}
//
//		$head = array('manga'=> $name);
//
//		header( 'Content-Type: application/json; charset=utf-8' );
//		echo $val= str_replace('\\/', '/', json_encode($head,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//	}else if (isset($_GET['all_latest'])){
//		$query1 = "SELECT * FROM tbl_course JOIN tbl_author ON tbl_course.author = tbl_author.id_author JOIN tbl_category ON tbl_course.category = tbl_category.cat_id WHERE tbl_course.status = 1 ORDER BY tbl_course.id_packs DESC";
//
//		$sql1 = mysqli_query($conn, $query1);
//
//		$androidStore = $result['authentication'];
//		$iosStore = $result['your_website'];
//		$name = array();
//
//		while ($course = mysqli_fetch_assoc($sql1)) {
//
//			$queLec = mysqli_query($conn, "SELECT * FROM tbl_course_lecture WHERE cl_id = '".$course['id_packs']."' ORDER BY tbl_course_lecture.lec_id ASC");
//
//			$data = responseApi($course, $queLec);
//
//			array_push($name, $data);
//		}
//
//		$head = array('manga'=> $name);
//
//		header( 'Content-Type: application/json; charset=utf-8' );
//		echo $val= str_replace('\\/', '/', json_encode($head,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//	}else if (isset($_GET['category'])) {
//
//		$json3 = array();
//
//		$query3 = "SELECT * FROM tbl_category WHERE cat_status = '1' ORDER BY cat_id DESC";
//		$sql3 = mysqli_query($conn, $query3);
//
//		while ($data3 = mysqli_fetch_assoc($sql3)) {
//
//			$row3['cat_id'] = $data3['cat_id'];
//			$row3['photo_cat'] = $file_path.'image/'.$data3['photo_cat'];
//			$row3['name'] = $data3['cat_name'];
//			$row3['status'] = $data3['cat_status'];
//			$row3['color'] = $data3['cat_background'];
//
//			array_push($json3, $row3);
//		}
//		$row['category'] = $json3;
//		header( 'Content-Type: application/json; charset=utf-8' );
//	    echo $val= str_replace('\\/', '/', json_encode($row,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//
//	}else if (isset($_GET['detail'])) {
//		$idc = $_GET['detail'];
//
//		$query1 = "SELECT * FROM tbl_course JOIN tbl_author ON tbl_course.author = tbl_author.id_author JOIN tbl_category ON tbl_course.category = tbl_category.cat_id WHERE id_packs = '".$idc."' ORDER BY tbl_course.id_packs ASC";
//
//		$sql1 = mysqli_query($conn, $query1);
//
//		$androidStore = $result['authentication'];
//		$iosStore = $result['your_website'];
//		$name = array();
//		$course = mysqli_fetch_assoc($sql1);
//
//		$queLec = mysqli_query($conn, "SELECT * FROM tbl_course_lecture WHERE cl_id = '".$course['id_packs']."' ORDER BY tbl_course_lecture.lec_id ASC");
//
//		$data = responseApi($course, $queLec);
//
//		$head = array('manga'=> $data);
//
//		header( 'Content-Type: application/json; charset=utf-8' );
//		echo $val= str_replace('\\/', '/', json_encode($head,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//	}else if (isset($_GET['favorite'])) {
//
//		$idUser = $_GET['favorite'];
//
//		$query1 = "SELECT * FROM tbl_course JOIN tbl_author ON tbl_course.author = tbl_author.id_author JOIN tbl_category ON tbl_course.category = tbl_category.cat_id JOIN tbl_favorites ON tbl_course.id_packs = tbl_favorites.id_fav_course JOIN tbl_user ON tbl_favorites.id_fav_user = tbl_user.id_user WHERE tbl_favorites.id_fav_user = '".$idUser."' AND status = 1 ORDER BY tbl_favorites.id_favorites DESC";
//
//		$sql1 = mysqli_query($conn, $query1);
//		$name = array();
//
//		while ($course = mysqli_fetch_assoc($sql1)) {
//
//			$queLec = mysqli_query($conn, "SELECT * FROM tbl_course_lecture WHERE cl_id = '".$course['id_packs']."' ORDER BY tbl_course_lecture.lec_id ASC");
//
//			$data = responseApi($course, $queLec);
//
//			array_push($name, $data);
//		}
//
//		$head = array('manga'=> $name);
//
//		header( 'Content-Type: application/json; charset=utf-8' );
//		echo $val= str_replace('\\/', '/', json_encode($head,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//	}else if (isset($_GET['slider'])) {
//
//		$limit=SLIDER;
//
//		$query1 = "SELECT * FROM tbl_course JOIN tbl_author ON tbl_course.author = tbl_author.id_author JOIN tbl_category ON tbl_course.category = tbl_category.cat_id WHERE status = 1 ORDER BY tbl_course.id_packs ASC LIMIT $limit";
//
//		$sql1 = mysqli_query($conn, $query1);
//
//		$name = array();
//
//		while ($course = mysqli_fetch_assoc($sql1)) {
//
//			$queLec = mysqli_query($conn, "SELECT * FROM tbl_course_lecture WHERE cl_id = '".$course['id_packs']."' ORDER BY tbl_course_lecture.lec_id ASC");
//
//			$data = responseApi($course, $queLec);
//
//			array_push($name, $data);
//		}
//
//		$head = array('manga'=> $name);
//
//		header( 'Content-Type: application/json; charset=utf-8' );
//	    echo $val= str_replace('\\/', '/', json_encode($head,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//	}else if (isset($_GET['search'])) {
//
//		$search = $_GET['search'];
//
//		$query1 = "SELECT * FROM tbl_course JOIN tbl_author ON tbl_course.author = tbl_author.id_author JOIN tbl_category ON tbl_course.category = tbl_category.cat_id WHERE tbl_course.name LIKE '%".$search."%' AND status = 1 ORDER BY tbl_course.id_packs DESC";
//
//		$sql1 = mysqli_query($conn, $query1);
//
//		$androidStore = $result['authentication'];
//		$iosStore = $result['your_website'];
//		$name = array();
//
//		while ($course = mysqli_fetch_assoc($sql1)) {
//
//			$queLec = mysqli_query($conn, "SELECT * FROM tbl_course_lecture WHERE cl_id = '".$course['id_packs']."' ORDER BY tbl_course_lecture.lec_id ASC");
//
//			$data = responseApi($course, $queLec);
//
//			array_push($name, $data);
//		}
//
//		$head = array('manga'=> $name);
//
//		header( 'Content-Type: application/json; charset=utf-8' );
//		echo $val= str_replace('\\/', '/', json_encode($head,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//	}else if (isset($_GET['setting'])) {
//
//		$query1 = "SELECT * FROM tbl_setting";
//		$sql1 = mysqli_query($conn, $query1);
//		$ads = array();
//
//		while ($set = mysqli_fetch_assoc($sql1)) {
//			$row['ads'] = $set['ads'];
//			$row['startapplivemode'] = $set['startapplivemode'];
//			$row['startappaccountid'] = $set['startappaccountid'];
//			$row['androidappid'] = $set['androidappid'];
//			$row['iosappid'] = $set['iosappid'];
//			$row['admobreward'] = $set['admobreward'];
//			$row['banner'] = $set['banner'];
//			$row['interstitial'] = $set['interstisial'];
//			$row['unitylivemode'] = $set['unitylivemode'];
//			$row['unitygameid'] = $set['unitygameid'];
//			$row['unitybanner'] = $set['unitybanner'];
//			$row['unityinterstitial'] = $set['unityinterstisial'];
//			$row['unityreward'] = $set['unityreward'];
//
//			array_push($ads, $row);
//		}
//
//		header( 'Content-Type: application/json; charset=utf-8' );
//	    echo $val= str_replace('\\/', '/', json_encode($ads,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//	}
//
//    else if (isset($_GET['display_comment'])){
//
//		$idBook = $_GET['display_comment'];
//
//		$query1 = "SELECT * FROM tbl_comments JOIN tbl_user ON tbl_comments.id_user = tbl_user.id_user WHERE tbl_comments.id_book = '".$idBook."' ORDER BY tbl_comments.id_comments DESC";
//
//		$sql1 = mysqli_query($conn, $query1);
//
//		$name = array();
//
//		while ($comments = mysqli_fetch_assoc($sql1)) {
//
//			$comment['id_user'] = $comments['id_user'];
//			$comment['name_user'] = $comments['name_user'];
//			$comment['comment_text'] = $comments['comment_text'];
//			$comment['comment_created'] = $comments['comment_created'];
//			$comment['photo_user'] = $image_path.$comments['photo_user'];
//
//			array_push($name, $comment);
//		}
//
//		header( 'Content-Type: application/json; charset=utf-8' );
//	    echo $val= str_replace('\\/', '/', json_encode($name,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//	}
//
//    else if (isset($_GET['announcement'])){
//		$id = $_GET['announcement'];
//
//		$query1 = "SELECT * FROM tbl_announcement_content JOIN tbl_announcement ON tbl_announcement_content.id_announcement = tbl_announcement.id_announcement WHERE id_user_announcement = '".$id."'";
//
//		$sql1 = mysqli_query($conn, $query1);
//
//		$name = array();
//		$totalUnread = 0;
//
//		while ($announcement = mysqli_fetch_assoc($sql1)) {
//			if($announcement['status_announcement'] == 0){
//				$total++;
//				$totalUnread = $total;
//			}
//			$data['id'] = $announcement['id_announcement'];
//			$data['title'] = $announcement['title_announcement'];
//			$data['short_title'] = $announcement['short_announcement'];
//			$data['statusRead'] = $announcement['status_announcement'];
//			$data['date'] = $announcement['time_announcement'];
//			$data['description'] = $announcement['desc_announcement'];
//			array_push($name, $data);
//		}
//
//		$announcement = array('announcement'=> $name, 'total_unread'=> $totalUnread);
//
//		header( 'Content-Type: application/json; charset=utf-8' );
//	    echo $val= str_replace('\\/', '/', json_encode($announcement,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//	}
//
//    else if (isset($_GET['detail_announcement']) && isset($_GET['id_user'])){
//		$idUser = $_GET['id_user'];
//		$idAnnouncement = $_GET['detail_announcement'];
//
//		$query1 = "SELECT * FROM tbl_announcement_content JOIN tbl_announcement ON tbl_announcement_content.id_announcement = tbl_announcement.id_announcement
//		WHERE tbl_announcement_content.id_user_announcement = '".$idUser."' AND tbl_announcement_content.id_announcement = '".$idAnnouncement."'";
//
//		$sql1 = mysqli_query($conn, $query1);
//
//		$announcement = mysqli_fetch_assoc($sql1);
//
//		if($announcement['status_announcement'] == 0){
//			$total = mysqli_num_rows(mysqli_query($conn, $query1));
//			$totalUnread = $total;
//		}
//
//		$data['id'] = $announcement['id_announcement'];
//		$data['title'] = $announcement['title_announcement'];
//		$data['short_title'] = $announcement['short_announcement'];
//		$data['statusRead'] = $announcement['status_announcement'];
//		$data['date'] = $announcement['time_announcement'];
//		$data['description'] = $announcement['desc_announcement'];
//
//		header( 'Content-Type: application/json; charset=utf-8' );
//	    echo $val= str_replace('\\/', '/', json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//		die();
//	}
//
//    else if (isset($_GET['getMyBookings'])){
//
//        $userID = $_GET['getMyBookings'];
//        $query1 = "SELECT * FROM booking_vm  WHERE user_id = '".$userID."' ORDER BY id DESC";
//
//        $sql1 = mysqli_query($conn, $query1);
//        $name = array();
//
//
//        while ($bookings = mysqli_fetch_assoc($sql1)) {
//
//            $comment['id'] = $bookings['id'];
//            $comment['booking_date'] = $bookings['create_date'];
//            $comment['booking_status'] = $bookings['booking_status'];
//            $comment['description'] = $bookings['admin_desc'];
//            $comment['return_date'] = $bookings['return_date'];
//            $comment['receive_date'] = $bookings['deliver_date'];
//            $comment['user_id'] = $bookings['user_id'];
//            $comment['book_id'] = $bookings['book_id'];
//            $comment['book_name'] = $bookings['book_name'];
//            $comment['book_photo'] = $image_content.$bookings['book_photo'];
//
//
//            array_push($name, $comment);
//        }
//
//        header( 'Content-Type: application/json; charset=utf-8' );
//        echo $val= str_replace('\\/', '/', json_encode($name,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//        die();
//    }
//?>
<!---->
<!--<!--http://localhost/mangaBookProject/api.php?getMyBookings=1-->-->

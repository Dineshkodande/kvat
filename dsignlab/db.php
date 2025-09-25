<?php
$host_mysql = "localhost";
$dbname_mysql = "test";
$username_mysql = "root";
$password_mysql = "";

	$conn_rw = mysqli_connect($host_mysql, $username_mysql, $password_mysql);
	if (!$conn_rw) {
		die("Connection failed" . mysqli_error($conn_rw));
	}
	
	mysqli_select_db($conn_rw, $dbname_mysql) or DIE ("DB name not available");
	
	$sql_settings="SELECT * from `settings` order by id asc";
	$result_settings=mysqli_query($conn_rw, $sql_settings);
	if (mysqli_num_rows($result_settings)>0){
		while($row_settings = mysqli_fetch_assoc($result_settings)){
			if($row_settings['settingName'] == 'hideHtml'){
				$hideHtml=$row_settings['settingValue'];
			}
			if($row_settings['settingName'] == 'hideCss'){
				$hideCss=$row_settings['settingValue'];
			}
			if($row_settings['settingName'] == 'hideJs'){
				$hideJs=$row_settings['settingValue'];
			}
		}
	}
	//echo "hideHtml=".$hideHtml;
	?>
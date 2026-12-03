<?php
include ("db_connect.inc");
session_start();
include ("header.inc");
include ("navbar.inc");

echo "<article id='main'>\r\n";

if ($_SERVER["REQUEST_METHOD"] == "POST" AND $_POST['submitCode']=="Site_Details" AND isset($_SESSION['user_name'])) {
	if ($_POST['Button']=="Update") {

			$websiteName = $_POST['fwebsitename'];
			//$siteURL = $_POST['furl'];
			$siteEmailAddress = $_POST['fsiteemailaddress'];			
		
			$query1 = "UPDATE `Globals` SET `Value`='$websiteName' WHERE `Global`='Website Name'";
			mysqli_query($cxn,$query1);
			
			//$query2 = "UPDATE `Globals` SET `Value`='$siteURL' WHERE `Global`='URL'";
			//mysqli_query($cxn,$query2);
			
			$query3 = "UPDATE `Globals` SET `Value`='$siteEmailAddress' WHERE `Global`='Site Email Address'";
			mysqli_query($cxn,$query3);			
			
			$url1 = "sitedetails.php";
			$location = "Location: ".$url1;
			header($location);
			die();
	} elseif ($_POST['Button']=="Cancel") {
		$url = "sitedetails.php";
		$location = "Location: ".$url;
		header($location);
		die();	
	}
}


if ( isset($_SESSION['first_name']) AND isset($_SESSION['user_name']) AND $_SESSION['auth_lev']==3 ) {
	
	$query1 = "SELECT `Value` FROM `Globals` WHERE Global='Website Name'";
	$result1 = mysqli_query($cxn,$query1);
	$row1 = mysqli_fetch_assoc($result1);
	$websiteName = $row1['Value'];
	
	//$query2 = "SELECT `Value` FROM `Globals` WHERE Global='URL'";
	//$result2 = mysqli_query($cxn,$query2);
	//$row2 = mysqli_fetch_assoc($result2);
	//$siteURL = $row2['Value'];	
	
	$query3 = "SELECT `Value` FROM `Globals` WHERE Global='Site Email Address'";
	$result3 = mysqli_query($cxn,$query3);
	$row3 = mysqli_fetch_assoc($result3);
	$siteEmailAddress = $row3['Value'];	
	
	if (isset($message)) {
		echo "$message\r\n";
	}
	
	$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';	
	
	echo "<h3>Site Details</h3>\r\n
	<div>\r\n";	
	
	echo "Visitor IP: " . htmlspecialchars($ip) . "<br>
	<form action='".htmlentities($_SERVER['PHP_SELF'])."' method='post'>\r\n
	<table>\r\n
	<tr><td>Website Name: </td><td><input type='text' name='fwebsitename' value='$websiteName'></td></tr>\r\n";
	//<tr><td>URL: </td><td><input type='text' name='furl' value='$siteURL'></td></tr>\r\n
	echo "<tr><td>Site Email Address: </td><td><input type='text' name='fsiteemailaddress' value='$siteEmailAddress' style='width: 300px'></td></tr>\r\n	
	</table>\r\n
	<input type='hidden' id='submitCode' name='submitCode' value='Site_Details'>\r\n
	<input type='submit' name='Button' value='Update' />\r\n
	<input type='submit' name='Button' value='Cancel' />\r\n
	</form>\r\n
	<br>\r\n
	</div>\r\n";
} else {
	echo "<div class=\"error\">Restricted Area. You need administrative priviledges to access this page.</div>";
}

echo "</article>";

include ("footer.inc");
?>
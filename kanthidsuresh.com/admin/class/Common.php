<?php

	class Common
	{
		private $imagesTargetFolderName 	=	"../upload/dynamicImages/";
		private $newFolder              	=	"../upload/";
		private $con;
		private $power;

		function __construct() 
		{
	        // $this->power     =  DatabaseConnections::connection();  			// connection function call using object
			$this->power        			=  new DatabaseConnections();  			// connection function call using object
			$this->power      	=  $this->power->connection();  			// connection function call using object
			// $this->power->connection();  
	    }

	    public function filterData($data)
		{
		    $data = trim($data);
		    $data = stripslashes($data);
		    $data = htmlspecialchars($data);
		    $data = mysqli_real_escape_string($this->power,$data);
		    return $data;
    	}

    	function getClientIpAddress() 
    	{
		    $ipaddress = '';
		    if (isset($_SERVER['HTTP_CLIENT_IP']))
		        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
		    else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
		        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
		    else if(isset($_SERVER['HTTP_X_FORWARDED']))
		        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
		    else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
		        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
		    else if(isset($_SERVER['HTTP_FORWARDED']))
		        $ipaddress = $_SERVER['HTTP_FORWARDED'];
		    else if(isset($_SERVER['REMOTE_ADDR']))
		        $ipaddress = $_SERVER['REMOTE_ADDR'];
		    else
		        $ipaddress = 'UNKNOWN';
		    return $ipaddress;
		}

    	public function errorLog($sql)
		{
		   return error_log(date('Y-m-d H:i:s').", ".mysqli_error($this->power)."\r\n\n",3,"php.log");
    	}

    	public function filterWithTrimRealEscape($data)
	    {
	    	$data = trim($data);
		    $data = mysqli_real_escape_string($this->power,$data);
		    return $data ;
	    }

	    public function filterWithRealEscape($data=null)
	    {
		    $data = mysqli_real_escape_string($this->power,$data);
		    return $data ;
	    } 

	    public function sessionMessage($messageName)
	    {
	    	if(session_id() == ""){session_start();}
	        if(isset($_SESSION[$messageName]))
	        {
	            echo $_SESSION[$messageName];
	            unset($_SESSION[$messageName]);
	        }
	    }

	    public function errorCheck($query)
	    {
	    	if($_SERVER['HTTP_HOST'] == 'localhost')
    		{
           
		   		$classname 			= get_called_class();
		   		$error     			= $this->power->error;
		   		$errortype			= $this->power->errno;
		   		$dbgt 	   			= debug_backtrace();
		   		$scriptName 	    = $_SERVER['SCRIPT_NAME'];


		   		echo "<div style='position:fixed;z-index:400;top:20%;border:5px solid red;width:600px;left:0;right:0;margin:auto;padding:20px;background:white;'><h1>Sorry to disturb you !! But an error is found in the $classname.php file </h1>
		            <p>Mysql says : ".$error."</p>
		            <p>On line no. : {$dbgt['1']['line']} ->  $scriptName </p>
		            <p>Mysql consider type of this error as ".$errortype." </p>
		            <p>The error is regarding the following query :</p>
		            <p>".$query."</p>
		   		</div>";
		   		die();
		   	}
     	}	

	    private function fetchAll($query)                           // MAIN QUERY FOR ALL
		{																	
	    	$data  = mysqli_query($this->power,$query) or $this->errorCheck($query);
// 			return mysqli_fetch_all($data,MYSQLI_ASSOC); 
                $registros = array();
                while($row = $data->fetch_assoc()){
                   $registros[] = $row;
                }
                
                return $registros;
			
		
		}

		private function fetchOne($query)                           // MAIN QUERY FOR ONE
		{																	
	  		$data  = mysqli_query($this->power,$query) or $this->errorCheck($query);
			return mysqli_fetch_assoc($data); 

		}

	    public function mailingSystemFunction($columnNames,$tableName,$status)			// Fetching one row with isDeleted,Status
		{
			if($status!=null){ $status = "AND status = '".$status."'" ;}
		    $query = "SELECT  $columnNames  FROM `$tableName` WHERE isDeleted = '0' $status ";
			return $this->fetchOne($query);
		}

	    public function authMail($to,$subject,$mailMessage)
	    {
	    	$columnNames      			=   "emailSignature,formFromEmailId,formFromEmailIdPassword,emailHost,emailSenderName,smtpSecure,portNo";
	  		$mailSetting 				=   $this->mailingSystemFunction("$columnNames","setting","1");

	    	$portNo 					=   $this->filterData($mailSetting['portNo']);
	    	$smtpSecure 				=   $this->filterData($mailSetting['smtpSecure']);
	    	$host 						=   $this->filterData($mailSetting['emailHost']);
	    	$fromName 			 		=	$this->filterData($mailSetting['emailSenderName']);
	    	$password	   				=	$this->filterData($mailSetting['formFromEmailIdPassword']);
	    	$from	   					=	$this->filterData($mailSetting['formFromEmailId']);
	    	$signature	   				=	$mailSetting['emailSignature'];

			require_once("authMail/class.phpmailer.php");
	    	require_once("authMail/class.smtp.php"); 

	    	if(session_id() == ""){session_start();}
	        $mail = new PHPMailer(); // create a new object
			$mail->IsSMTP(); // enable SMTP
			$mail->SMTPDebug = 1; 
			$mail->SMTPAuth = true; // authentication enabled
			$mail->SMTPSecure = $smtpSecure; // secure transfer enabled REQUIRED for GMail
		    $mail->Host = $host;
			$mail->Port = $portNo; // or 587
			$mail->IsHTML(true);
			
			$mail->Username = $from;
			$mail->Password = $password;
			
			$to_array = explode(',',$to);
			
			if (count($to_array)) 
			{
				foreach($to_array as $to)
				{
					$mail->SetFrom($from,$fromName);
					$mail->AddAddress($to);
				}
			}
			
			$mail->Subject = $subject;
			$mail->Body =$mailMessage."<br><br>".$signature;

			if(!$mail->Send())
			{
				// return $mail->ErrorInfo;
				return false;
			}
			else{return true;}
	    }

	    public function moveImage($targetFolder,$file,$columnName)
	    {
			$image        				= $file['name'];
	    	$imageTmpName  				= $file['tmp_name'];
	       	$imageSize     				= $file['size'];
	       	$imageType     				= $file['type'];

	        $imageWithDateTime 			= date('dmYhis')."_".$image;
	        move_uploaded_file($imageTmpName, $targetFolder.$imageWithDateTime);
	       return	$imageName 		=	",$columnName  =	'$imageWithDateTime'";
	    }

	    public function moveImageWithHeightWidth($targetFolder,$file,$columnName,$height,$width)
	    {
			$image        				= $file['name'];
	    	$imageTmpName  				= $file['tmp_name'];
	       	$imageSize     				= $file['size'];
	       	$imageType     				= $file['type'];

	        $imageWithDateTime 			= date('dmYhis')."_".$image;

	        $this->imageResize($imageWithDateTime,$imageType,$imageSize,$imageTmpName,$height,$width,$targetFolder);
	       return	$imageName 		=	",$columnName  =	'$imageWithDateTime'";
	    }

	    public function moveImageMultipleWithHeightWidth($targetFolder,$imageWithDateTime,$imageWithoutDateTime,$columnName,$key,$height,$width)
	    {
	    	
	    	$imageTmpName 		=	$imageWithoutDateTime['tmp_name'][$key]; 		
	    	$imageSize 			=	$imageWithoutDateTime['size'][$key]; 		
	    	$imageType 			=	$imageWithoutDateTime['type'][$key]; 

	        $this->imageResize($imageWithDateTime,$imageType,$imageSize,$imageTmpName,$height,$width,$targetFolder);
	       return	$imageName 		=	",$columnName  =	'$imageWithDateTime'";
	    }

	    public function forgotPassMail($to,$from,$subject,$userName,$emailId,$password,$reloadPageName)
	    {

			$message ="
			<html>
			<head>
			<title>Your User Name and Password is as given below </title>
			</head>
			<body>
			<p>Login with the given User name and New Password.</p>
			<table border='1px solid red'>
			<tr>
				<th> Registered Email Id </th>
				<th> User Name </th>
				<th> New Password </th>
			</tr>
			<tr>	
				<td>".$emailId."</td>
				<td>".$userName."</td>
				<td>".$password."</td>
			</tr>
			</table>
			</body>
			</html>
			";

			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
			$headers .= "From:".$from."\r\n";

			if(mail($to,$subject,$message,$headers))
			{

				$_SESSION['forgotPassMsg'] = "<span style='color:green;margin-right: 81px;margin-left: 43px;'class='fa fa-check'>&nbsp Password has been sent to your Registered Email Id.</span>";
			}
			else
			{
				$_SESSION['forgotPassMsg'] = "<span style='color:red;margin-right: 81px;margin-left: 16px;' class='fa fa-times'>&nbsp Something Error ! Please contact to the administrator.</span>";
			}
			header("location:".$redirectPageName.".php");
	    }

	    public function addPersonalMail()
	    {
	    	if(session_id() == ""){session_start();}

	    	$tableName          =   $this->filterData($_POST['sendTableName']);
	    	$date 				=	date("Y-m-d H:i:s");

	    	$fromEmail 			=	$this->filterData($_POST['fromEmail']);
	    	$toEmail 			=	$this->filterData($_POST['toEmail']);
	    	$subject 		 	=	$this->filterData($_POST['subject']);
	    	$message 			=	$_POST['message'];


		    $query 	=	"INSERT INTO `$tableName` SET 
													fromEmail 		= '$fromEmail',
													toEmail 		= '$toEmail',
													subject 		= '$subject',
													message 		= '$message',
													createdDate 	= '$date' ";
			
       		if(mysqli_query($this->power,$query)) 
       		{
   				$headers = "MIME-Version: 1.0" . "\r\n";
				$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
				$headers .= "From:".$fromEmail."\r\n";

				if(mail($toEmail,$subject,$message,$headers))
				{echo "sentMail";}
				else{echo "errorMail";}
			}
			else{echo "errorMail";}
	    }

	     public function forwordPersonalMail()
	    {
	    	if(session_id() == ""){session_start();}

	    	$tableName          =   $this->filterData($_POST['forwordedTableName']);
	    	$date 				=	date("Y-m-d H:i:s");
	    	$id 				=	$this->filterData($_POST['id']);

	    	$fromEmail 			=	$this->filterData($_POST['fromEmail']);
	    	$toEmail 			=	$this->filterData($_POST['toEmail']);
	    	$subject 		 	=	$this->filterData($_POST['subject']);
	    	$message 			=	$_POST['message'];


		    $query 	=	"INSERT INTO `$tableName` SET 
													fromEmail 		= '$fromEmail',
													toEmail 		= '$toEmail',
													subject 		= '$subject',
													message 		= '$message',
													modifiedDate 	= '$date' ";
	       	
			
       		if(mysqli_query($this->power,$query)) 
       		{
   				$headers = "MIME-Version: 1.0" . "\r\n";
				$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
				$headers .= "From:".$fromEmail."\r\n";

				if(mail($toEmail,$subject,$message,$headers))
				{echo "sentMail";}
				else{echo "errorMail";}
			}
			else{echo "errorMail";}
	    }

	    public function forgotUserNameMail($to,$from,$subject,$emailId,$userNameResult,$reloadPageName)
	    {

			$message ="
			<html>
			<head>
			<title>Your Username and Registered Email id are as given below </title>
			</head>
			<body>
			<p>Login with the given Username and Your Password.</p>
			<table border='1px solid red'>
			<tr>
				<th> Registered Email Id </th>
				<th> Username  </th>
			</tr>
			<tr>	
				<td>".$emailId."</td>
				<td>".$userNameResult."</td>
			</tr>
			</table>
			</body>
			</html>
			";

			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
			$headers .= "From:".$from."\r\n";

			if(mail($to,$subject,$message,$headers))
			{
				$_SESSION['forgotUserNameMsg'] = "<span style='color:green;margin-right: 81px;margin-left: 30px;'class='fa fa-check'>&nbsp User Name has been sent to your Registered Email Id.</span>";
			}
			else
			{
				$_SESSION['forgotUserNameMsg'] = "<span style='color:red;margin-right: 81px;margin-left: 16px;' class='fa fa-times'>&nbsp Something Error ! Please contact to the administrator.</span>";
			}
			header("location:".$redirectPageName.".php");
	    }

	    public function imageResize($fname,$ftype,$fsize,$ftmp,$height,$width,$path)
		{
			if (($ftype == "image/jpeg" || $ftype == "image/pjpeg" ||  $ftype=="image/jpg" ||  $ftype=="image/JPG" || $ftype == "image/JPEG" ||  $ftype == "image/gif" || $ftype == "image/x-png" || $ftype == "image/png" || $ftype=="image/PNG") && ($fsize < 4000000))
			{
				$max_upload_width 	= 	$width;
				$max_upload_height	=	$height;

				if($ftype == "image/jpeg" || $ftype == "image/pjpeg")	{	$image_source = imagecreatefromjpeg($ftmp);	}		
				if($ftype == "image/gif")								{	$image_source = imagecreatefromgif($ftmp);	}	
				if($ftype == "image/bmp")								{	$image_source = imagecreatefromwbmp($ftmp);	}			
				if($ftype == "image/x-png")								{	$image_source = imagecreatefrompng($ftmp);	}
				if($ftype == "image/png")								{	$image_source = imagecreatefrompng($ftmp);	}
			
				$remote_file = $path.$fname;
					
				@imagejpeg($image_source,$remote_file,100);
				@chmod($remote_file,0644);

				// get width and height of original image
				list($image_width, $image_height) = getimagesize($remote_file);		
					
				$new_width		=	$width; 
				$new_height		=	$height;
				
				$new_image 		= 	@imagecreatetruecolor($new_width , $new_height);
				$image_source 	= 	@imagecreatefromjpeg($remote_file);
			
				@imagecopyresampled($new_image, $image_source, 0, 0, 0, 0, $new_width, $new_height, $image_width, $image_height);
				@imagejpeg($new_image,$remote_file,100);
			
				@imagedestroy($new_image);
			//}
		
				@imagedestroy($image_source);
				return;
			}
		}

		public function imageResize11($image,$height,$width,$path)
		{
		  	if(!empty($image)) //the image to be uploaded is a JPG I already checked this
		  	{
			     $source_image = imagecreatefromjpeg($image);
			     $source_imagex = imagesx($source_image);
			     $source_imagey = imagesy($source_image);

			     $dest_imagex = $height;
			     $dest_imagey = $width;

			     $image2 = imagecreatetruecolor($dest_imagex, $dest_imagey);
			     imagecopyresampled($image2, $source_image, 0, 0, 0, 0,
			     $dest_imagex, $dest_imagey, $source_imagex, $source_imagey);

			     imagejpeg($image2, $path, 100);
			}	
		}
		

    	public function deleteDetails($id,$tableName,$parmanentDeleteDetails)
		{
			if(session_id() == ""){session_start();}
			if( strtolower($parmanentDeleteDetails) == 'yes' && !empty($parmanentDeleteDetails))
			{
				$data 			  =	"DELETE FROM `$tableName` WHERE id = '$id'";
			}
			else
			{
				$data 			  = "UPDATE `$tableName` SET isDeleted = '1' WHERE id ='$id'";
			}

			$query 				 =	mysqli_query($this->power,$data);

			if($query){echo "deleted";}
			else{ echo "notDeleted";}
		}

		public function deleteMultiple()
		{
			if(session_id() == ""){session_start();}

			$tableName = $_POST['tablet'];


			if(!empty($_POST['multipleDelete']))
			{
				$all = implode(",", $_POST['multipleDelete']);
				try
				{
					$sql = "UPDATE `$tableName` SET isDeleted = '1' WHERE id  IN($all)";

					if(mysqli_query($this->power,$sql) or $this->errorLog($sql)){echo "multipleDelete";}
					else{echo "error";}
				}catch(PDOException $errorMsg){$this->errorLog($errorMsg);}
			}else{echo "noBlank";}		
		}

		public function statusAction($id,$tableName,$statusValue)
		{
			if(session_id() == ""){session_start();}

			$dateTime 			=	date("Y-m-d H:i:s");
			if(1 == $statusValue)
			{
				 $data 			  =	"UPDATE `$tableName` SET status = '0' , modifiedDate= '$dateTime' WHERE id = '$id'";
			}
			else
			{
				$data 			  = "UPDATE `$tableName` SET status = '1' , modifiedDate= '$dateTime' WHERE id = '$id'";
			}

			if(mysqli_query($this->power,$data)){echo "success";}
			else{ echo "error";}
		}

		public function changePassword()
		{
		  if(session_id() == ""){session_start();}
		  $dateTime 				=	date('Y-m-d H:i:s');
		  $id 						=	$_SESSION['id'];

		  $oldPass					= 	md5($this->filterWithTrimRealEscape($_POST['oldPass']));
		  $newPass					=	md5($this->filterWithTrimRealEscape($_POST['newPass']));
		  $confirmPass 				= 	md5($this->filterWithTrimRealEscape($_POST['confirmPass']));
		  if(null!=$oldPass && null!=$newPass && null!=$confirmPass)
		  {
		  	  $data 					=	"SELECT password FROM `admin` WHERE id='$id'";
		   	  $query 					=	mysqli_query($this->power,$data);
		      $result 					=	mysqli_fetch_assoc($query);
		      
			    if(isset($result['password'])){
				    if($result['password']   == $oldPass){
				    	if($newPass == $confirmPass){
				    		$data_update 		=	"UPDATE `admin` SET password = '$newPass', modifiedDate='$dateTime' WHERE id = '$id'";
				    		$password_update 	=	mysqli_query($this->power,$data_update);
				    		if($password_update)
				    		{
				    			echo "successPass";
				    		}
				    	}
				    	else{echo "errorNewConfPass";}
					}
					else{echo "errorOldPass";}	
			    }
			}
		}

		public function forgotPass($errorReloadPageName)
		{
			if(session_id() == ""){session_start();}
			$date  			=		date('Y-m-d H:i:s');
			$user_name 		=		$this->filterData($_POST['userName']);
			$email_id 		=		$this->filterData($_POST['emailId']);

		    $data 				= "SELECT userName, emailId ,password FROM `admin` WHERE userName = '$user_name' AND emailId = '$email_id'  ";
			$query 				= 	mysqli_query($this->power,$data);
			$result 			=	mysqli_fetch_assoc($query);

			$querySetting 		= "SELECT formFromEmailId FROM `setting` WHERE isDeleted = '0' AND status = '1'  ";
			$dataSetting 		= 	mysqli_query($this->power,$querySetting);
			$resultSetting 		=	mysqli_fetch_assoc($dataSetting);

			$to   		=  $result['emailId'] ;
			$from   	=  $resultSetting['formFromEmailId'] ;
			$subject   	=  "Reset Password Mail" ;

			$length 				= 8 ;
     		$chars 					= "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    		$password 				= $this->filterWithTrimRealEscape(substr(str_shuffle( $chars ), 0, $length ));
    		$passwordForUpdate 		= md5($password);

			$userName   =  $result['userName'] ;
			$emailId   	=  $result['emailId'] ;

			$message ="
			<html>
			<head>
			<title>Your User Name and Password is as given below </title>
			</head>
			<body>
			<p>Login with the given User name and New Password.</p>
			<table border='1px solid red'>
			<tr>
				<th> Registered Email Id </th>
				<th> User Name </th>
				<th> New Password </th>
			</tr>
			<tr>	
				<td>".$emailId."</td>
				<td>".$userName."</td>
				<td>".$password."</td>
			</tr>
			</table>
			</body>
			</html>
			";

			if($userName == $user_name && $emailId == $email_id)
			{
				$data2 = "UPDATE `admin` SET password = '$passwordForUpdate', modifiedDate='$date' WHERE emailId = '$emailId' AND userName = '$userName'";
				$query 		= 	mysqli_query($this->power,$data2);

				// $this->forgotPassMail($to,$from,$subject,$userName,$emailId,$password,$errorReloadPageName);
				$sentDoneAdministrator = $this->authMail($to,$subject,$message);

				if($sentDoneAdministrator==true)
				{

					$_SESSION['forgotPassMsg'] = "<span style='color:green;margin-right: 81px;margin-left: 43px;'class='fa fa-check'>&nbsp Password has been sent to your Registered Email Id.</span>";
				}
				else
				{
					$_SESSION['forgotPassMsg'] = "<span style='color:red;margin-right: 81px;margin-left: 16px;' class='fa fa-times'>&nbsp Something Error ! Please contact to the administrator.</span>";
				}
			}
			else
			{
				$_SESSION['forgotPassMsg'] = "<span style='color:red;margin-right: 81px;margin-left: 16px;' class='fa fa-times'>&nbsp User Id OR Email id is Incorrect ! Please enter correct details.</span>";
			}
			 
			header("location:".$errorReloadPageName.".php");
		}


		public function forgotUserName($errorReloadPageName)
		{
			if(session_id() == ""){session_start();}
			$date  			=		date('Y-m-d H:i:s');
			$password 		=		md5($this->filterWithTrimRealEscape($_POST['password']));
			$emailId 		=		$this->filterData($_POST['emailId']);

		    $data 		= "SELECT emailId ,password,userName FROM `admin` WHERE emailId = '$emailId' AND password = '$password' ";
			$query 		= 	mysqli_query($this->power,$data);
			$result 	=	mysqli_fetch_assoc($query);

			$querySetting 		= "SELECT formFromEmailId FROM `setting` WHERE isDeleted = '0' AND status = '1'  ";
			$dataSetting 		= 	mysqli_query($this->power,$querySetting);
			$resultSetting 		=	mysqli_fetch_assoc($dataSetting);

			$to   		=  $result['emailId'] ;
			$from   	=  $resultSetting['formFromEmailId'] ;
			$subject   	=  "Reset User Name Mail" ;

			$emailResult  	 = $result['emailId'];
			$passwordResult  = $result['password'];
			$userNameResult  = $result['userName'];

			$message ="
			<html>
			<head>
			<title>Your Username and Registered Email id are as given below </title>
			</head>
			<body>
			<p>Login with the given Username and Your Password.</p>
			<table border='1px solid red'>
			<tr>
				<th> Registered Email Id </th>
				<th> Username  </th>
			</tr>
			<tr>	
				<td>".$emailId."</td>
				<td>".$userNameResult."</td>
			</tr>
			</table>
			</body>
			</html>
			";

			if("$emailResult" == $emailId && "$passwordResult" == $password)
			{
				$sentDoneAdministrator = $this->authMail($to,$subject,$message);

				if($sentDoneAdministrator==true)
				{
					$_SESSION['forgotUserNameMsg'] = "<span style='color:green;margin-right: 81px;margin-left: 30px;'class='fa fa-check'>&nbsp User Name has been sent to your Registered Email Id.</span>";
				}
				else
				{
					$_SESSION['forgotUserNameMsg'] = "<span style='color:red;margin-right: 81px;margin-left: 16px;' class='fa fa-times'>&nbsp Something Error ! Please contact to the administrator.</span>";
				}
			}
			else
			{
				$_SESSION['forgotUserNameMsg'] = "<span style='color:red;margin-right: 81px;margin-left: 16px;' class='fa fa-times'>&nbsp Email Id OR Password is Incorrect ! Please enter correct details.</span>";
			}
			 
			header("location:".$errorReloadPageName.".php");
		}

		public function checkLoginOperation()
		{
			if(session_id() == ""){session_start();}
			$userName		=	$this->filterData($_POST['userName']);
 	        $password		=	md5($this->filterWithTrimRealEscape($_POST['password']));
 		    $data 			=	"SELECT userName,status,isDeleted,id FROM `admin` WHERE userName='$userName' AND password='".$password."'";
			$query 			=   mysqli_query($this->power,$data);		
			$data 			=   mysqli_fetch_array($query);	
			$num_rows 		=   mysqli_num_rows($query);
			if($num_rows>0){		
				if($data['status']=='1' && $data['isDeleted']=='0'){
					
					$_SESSION['id'] 				= $data['id'];

					$_SESSION['userName'] 			= $data['userName'];
						
					if(isset($_SESSION['login_check']))
					{
						unset($_SESSION['login_check']);
					}
						header("Location:dashboard.php");
				}
				else
				{
					$_SESSION['login_check'] = "<span class='fa fa-times'>&nbsp This User ID is not active. Please contact to administrator</span>";	
					header("Location:index.php");
				}
			}
			else {
				$_SESSION['login_check'] ="<span class='fa fa-times'>&nbsp User name or password is incorrect.</span>";
				header("Location:index.php");
			}							
		}

		public function checkLogoutOperation()
		{
			if(session_id() == ""){session_start();}
			unset($_SESSION['userName']);
			unset($_SESSION['id']);
			$_SESSION['message'] 	=	"<span style='color:red;font-size:20;'class='fa fa-check'>&nbsp Logged out successfully.</span>";
			header("Location:index.php");
		}

		public function myProfile($redirectPageName)
		{
	    	if(session_id() == ""){session_start();}
	    	$dateTime           = date('Y-m-d H:i:s');
	    	$id 			    = $_SESSION['id'];
	    	$userName     		= $this->filterData($_POST['userName']);
	    	$emailId      		= $this->filterData($_POST['emailId']);

	    	$targetFolder 	 	= $this->imagesTargetFolderName;
	       	$profilePicNew 				= "";
	       	$sentDoneAdministrator 		= "";
	       	$forMail 					= "";

	       	$forUserName           = $this->tableByIdColumnStatus($id,"userName,id,emailId","admin","1");

	    	if(null!=$userName && null!=$emailId)
	    	{	
		    	$name      			= $this->filterData($_POST['name']);

		    	$profilePic        								=   $this->filterData($_FILES['profilePic']['name']);
		    	$profilePicExtention     						=   pathinfo($profilePic, PATHINFO_EXTENSION);
		    	$profilePicExtentions    						=   array("jpg","JPG","JPEG","jpeg","png","PNG");

		    	if(in_array($profilePicExtention,$profilePicExtentions) || $profilePic==null)
		    	{
		    		if($profilePic)
		    		{
			    		$file = $_FILES['profilePic'];
	    				$profilePicNew .= $this->moveImage($targetFolder,$file,"profilePic"); // targetFolder,fileName,TableColumnName
	    			}

		       	    $data 				=	"UPDATE `admin` SET
												    		userName 			=	'$userName',
												    		emailId 			=	'$emailId',
												    		name 				=	'$name',
															modifiedDate 		=	'$dateTime'
															$profilePicNew

															 WHERE id 			=	'$id'";

					if(mysqli_query($this->power,$data))
					{
						if($forUserName['userName']!=$_SESSION['userName'])
						{
				       	 	unset($_SESSION['userName']);
							unset($_SESSION['id']);
							$_SESSION['userNameMsg'] 	=	"<span style='color:red;font-size: 21px;'class='fa fa-check'>&nbsp Username changed successfully ! Login with new details.</span>";
							header("Location:index.php");	
				       	}else
			       		{
							$_SESSION['message'] 	=	"<span style='color:green;font-size: 21px;'class='fa fa-check'>&nbsp Profile Updated successfully.</span>";
							header('location:'.$redirectPageName.'.php');
						}
			       	}
			       	else
			       	{
			       		$_SESSION['message'] = "<span style='color:red;margin-left: 224px;font-size: 20px;margin-top: 7px;' class='fa fa-times'>&nbsp Details not Updated ! Please try again.</span>";
			       		header('location:'.$redirectPageName.'.php');
			       	}
			    }
			    else
			    {
			    	$_SESSION['message'] = "<span style='color:red;margin-left: 224px;font-size: 20px;margin-top: 7px;' class='fa fa-times'>&nbsp Please Select Request File Only.</span>";
		       		header('location:'.$redirectPageName.'.php');
		       	}      	
		    }
		    else
		    {
		    	$_SESSION['message'] = "<span style='color:red;margin-left: 224px;font-size: 20px;margin-top: 7px;' class='fa fa-times'>&nbsp Username OR Email Id should not be blank.</span>";
		       	header('location:'.$redirectPageName.'.php');
		    }
		}

		public function removeProfile()
		{
    		if(session_id()==""){if(session_id() == ""){session_start();}}

    		$id 			    =	$_SESSION['id'];
	    	$tableName          =   $this->filterData("admin");
	    	$date 				=	date("Y-m-d H:i:s");

	    	$data1 			= "SELECT profilePic,id FROM `$tableName` WHERE id = '$id' AND isDeleted = '0' AND status = '1'";
			$query1 		= mysqli_query($this->power,$data1);
			$result         = mysqli_fetch_assoc($query1);

			if($result['profilePic']!=NULL || $result['profilePic']!="")
			{

		    	 $data 	=	"UPDATE `$tableName` SET 
														modifiedDate 	= '$date',
														profilePic 		= ''

														WHERE id        = '$id' ";

	       		if(mysqli_query($this->power,$data) or $this->errorLog($sql)) 
	       		{
				    echo "success";
	       		}
		       	else
		       	{
				    echo "error";
		       	}
		    }else{echo "already";}   	
    	}

    	public function removeSettingImage()
		{
    		if(session_id()==""){if(session_id() == ""){session_start();}}
	    	$imageName          =   "";
	    	$favicon          	=   "";
	    	$adminIndexBgImage  =   "";
	    	$imageName          =   $this->filterData($_POST['imageName']);
	    	$tableName          =   $this->filterData("setting");
	    	$date 				=	date("Y-m-d H:i:s");

	    	$data1 			= "SELECT favicon,adminIndexBgImage,id FROM `$tableName` WHERE isDeleted = '0' AND status = '1'";
			$query1 		= mysqli_query($this->power,$data1);
			$result         = mysqli_fetch_assoc($query1);

			if($imageName!=NULL || $imageName!="")
			{	
				if($imageName=="favicon"){if($result['favicon']!=NULL || $result['favicon']!=""){ $favicon = ",favicon = '' ";}else{echo "already";}}
				if($imageName=="adminIndexBgImage"){if($result['adminIndexBgImage']!=NULL || $result['adminIndexBgImage']!=""){ $adminIndexBgImage = ",adminIndexBgImage = '' ";}else{echo "already";}}
				if($favicon || $adminIndexBgImage)
				{
			        $sql 	=	"UPDATE `$tableName` SET 
															modifiedDate 			= '$date'
															$favicon
															$adminIndexBgImage

															WHERE id        		= '$result[id]' ";

		       		if(mysqli_query($this->power,$sql) or $this->errorLog($sql)) 
		       		{echo "success";}
			       	else
			       	{echo "error";} 
			    }   	 
		    }else{echo "already";}   		
    	}


		 public function updateDisplayOrder()
		 {
    		if(session_id() == ""){session_start();}

    		$id         		=   $_POST['LinkedFileId'];
	    	$tableName          =   $this->filterData($_POST['tableName']);
	    	$date 				=	date("Y-m-d H:i:s");

	    	$displayOrder 	 	=	$_POST['displayOrder'];

	    	$sql 	=	"UPDATE `$tableName` SET 
													modifiedDate 	= '$date',
													displayOrder 	= '$displayOrder'
													WHERE id = '$id' ";

	       	$query = mysqli_query($this->power,$sql) or $this->errorLog($sql) ;
			
       		if($query) 
       		{echo "updateDisplayOrder";}
	       	else{echo "error";}
    	}

//                           COMMON FUNCTIONS   FOR FETCHING RECORDS    ARE    GIVEN     BELOW       .......................     //

//    FOR ALL		

		public function tableByStatusAll($tableName,$status)
		{
			if($status!=null){ $status = "AND status = '".$status."'" ;}
		    $query = "SELECT * FROM `$tableName` WHERE isDeleted ='0' $status";						// Fetching one row with id,isDeleted
			return $this->fetchAll($query);	
		}

		public function tableByColumnStatusAll($columnName,$tableName,$status)
		{
			if($status!=null){ $status = "AND status = '".$status."'" ;}
		    $query = "SELECT * FROM `$tableName` WHERE isDeleted ='0' $status ";						// Fetching one row with id,isDeleted
			return $this->fetchAll($query);
		}

		public function tableByOrderAscDescStatus($fetchingDataOrderBy,$tableName,$ASC_or_DESC,$status)				// Fetching SUb-menu records with Parent-menu
		{
			if($status!=null){ $status = "AND status = '".$status."'" ;}	
			$query = "SELECT * FROM `$tableName` WHERE isDeleted='0' $status ORDER BY $fetchingDataOrderBy  $ASC_or_DESC ";
			
// 			print_r($query);die;
	        return $this->fetchAll($query);
    	}

    	public function tableByColumnOrderAscDescStatus($columnNames,$fetchingDataOrderBy,$tableName,$ASC_or_DESC,$status)				// Fetching SUb-menu records with Parent-menu
		{
			if($status!=null){ $status = "AND status = '".$status."'" ;}
        	$query = "SELECT $columnNames FROM `$tableName` WHERE isDeleted='0' $status ORDER BY $fetchingDataOrderBy  $ASC_or_DESC ";
        	return $this->fetchAll($query);
    	}

    	public function subMenuByStatus($parent_table_id,$childTableName,$columnInWhichParentIdIsStored,$status)				// Fetching SUb-menu records with Parent-menu
		{
			if($status!=null){ $status = "AND status = '".$status."'" ;}
        	$query = "SELECT * FROM `$childTableName` WHERE `$columnInWhichParentIdIsStored` = '$parent_table_id' AND isDeleted='0' $status ORDER BY displayOrder";
        	return $this->fetchAll($query);
    	}

    	public function tableByIdNameColumnIdStatus($id,$tableName,$columnNameInWhichIdAvailable,$orderBy,$ASC_DESC,$status)				// Fetching SUb-menu records with Parent-menu
		{
			if($status!=null){ $status = "AND status = '".$status."'" ;}
        	$query = "SELECT * FROM `$tableName` WHERE `$columnNameInWhichIdAvailable` = '$id' AND isDeleted='0' $status ORDER BY $orderBy $ASC_DESC";
        	return $this->fetchAll($query);
    	}

//    FOR ONE 

		public function tableByStatusOne($tableName,$status)
		{
			if($status!=null){ $status = "AND status = '".$status."'" ;}
		    $query = "SELECT * FROM `$tableName` WHERE isDeleted ='0' $status";						// Fetching one row with id,isDeleted
			return $this->fetchOne($query);
		}

		public function tableByIdStatus($id,$tableName,$status)												 // Fetching one row with id,isDeleted,ActiveStatus
		{
			if($status!=null){ $status = "AND status = '".$status."'" ;}
		    $query = "SELECT * FROM `$tableName` WHERE id ='$id' AND isDeleted = '0' $status";
			return $this->fetchOne($query);
		}

		public function tableByIdColumnStatus($id,$columnNames,$tableName,$status)			// Fetching one row with id,isDeleted,ActiveStatus
		{
			if($status!=null){ $status = "AND status = '".$status."'" ;}
		    $query = "SELECT  $columnNames  FROM `$tableName` WHERE id ='$id' AND isDeleted = '0' $status";
			return $this->fetchOne($query);
		}

		public function tableByColumnStatus($columnNames,$tableName,$status)			// Fetching one row with isDeleted,Status
		{
			if($status!=null){ $status = "AND status = '".$status."'" ;}
		    $query = "SELECT  $columnNames  FROM `$tableName` WHERE isDeleted = '0' $status ";
			return $this->fetchOne($query);
		}


//           FOR COUNTING       ......................................

		public function rowsNotDeletedStatus($tableName,$status)
		{
			if($status!=null){ $status = "AND status = '".$status."'" ;}

			$query = "SELECT * FROM `$tableName` WHERE isDeleted='0' $status ";
	    	$data  = mysqli_query($this->power,$query) or $this->errorCheck($query);
	        $countingNotDeletedRows  = mysqli_num_rows($data); 
	    	return $countingNotDeletedRows;
		}

		public function countingAllRows($tableName)
		{
			$query = "SELECT * FROM `$tableName`";
	    	$data  = mysqli_query($this->power,$query) or $this->errorCheck($query);
	        $countingAllRows  = mysqli_num_rows($data); 
	    	return $countingAllRows;
		}
		
		public function registrationStatus()
		{
			if(session_id() == ""){session_start();}
			
		
			$baseId = isset($_POST['id']) && $_POST['id'] != "" ? trim($_POST['id']) : '';
			$tableName = isset($_POST['tableName']) && $_POST['tableName'] != "" ? trim($_POST['tableName']) : '';
			$statusValue = isset($_POST['statusValue']) && $_POST['statusValue'] != "" ? trim($_POST['statusValue']) : '';

			// echo "<pre>";
			// print_r($_POST);die;

			$dateTime 			=	date("Y-m-d H:i:s");

			if(isset($statusValue,$baseId,$tableName) && !empty($statusValue) && !empty($baseId) && !empty($tableName))
			{
				 $data =	"UPDATE `$tableName` SET registration_status = '".$statusValue."' , modifiedDate= '".$dateTime."' WHERE id = '".$baseId."'";

			if(mysqli_query($this->power,$data)){
					$userdata = $this->tableByIdStatus($baseId,$tableName,'1'); 
				    
				if($userdata['registration_status'] == 2 ||  $userdata['registration_status'] == 3){
				    
				   
				    $fromEmail = "noreply@acmesolar.in";
				    $toEmail = $userdata['email'];
				
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
					$headers .= "From:".$fromEmail."\r\n";
					$toEmail = $toEmail;
					
					if($userdata['registration_status'] == 2){
					$subject ="Account activated with ACME Solar with your email ID(".$toEmail.")";}
					else if($userdata['registration_status'] == 3){
					    $subject ="Sorry! Your account has not been approved at ACME Solar with email ID(".$toEmail.")";
					   	}
					if($userdata['registration_status'] == 2){

					$message ='Dear '.$userdata['name'].',<br /><br /> Thanks for registering with ACME Solar, your account has been activated and now you are able to access the Bond Holder Information Section.<br />

                        Please <a href= "https://virtualpages.in/demo/acmesolar.in/bond_holder_information"> Click Here </a> and login with the Email ID/Username and password as you have entered at the time of registration.<br /><br />';
					}	else if($userdata['registration_status'] == 3){
					    
					    	$message ='Dear '.$userdata['name'].',<br /><br /> Thanks for registering with ACME Solar, your account hasn’t meet our policy that’s why your account has been rejected by the Website Administrator.';
					    
					}
				

					if($this->authMail($toEmail,$subject,$message))
						
					{echo "success";}
				
				    else{ echo "error";}
				  
				}else{ echo "error";}

				}else{ echo "error";}
			}else{ echo "error";}
		}

		
	}
?>
<?php
		
		error_reporting(E_ALL);

		ini_set('display_errors', 1);


		if(session_id() == ""){session_start();}

	class Add
	{	
		private $imagesTargetFolderName 	=	"../upload/dynamicImages/";
		private $pdfTargetFolderName 		=	"../upload/otherFiles/";
		private $power 						=	"";//leave it blank here
		private $commonFunction  			=	"";//leave it blank here
		function __construct() 
		{
			$this->commonFunction       =  new Common();  	// 		 
			// $this->power      = DatabaseConnections::connection();  			// connection function call using object
			$this->power      =  new DatabaseConnections();  			// connection function call using object
			$this->power      = $this->power->connection();  		
	    }




        public function addBanner(){
	    	if(session_id() == ""){session_start();}
			// print_r($_POST);die;

			// print_r($_FILES);die;



	    	$tableName          =   $this->commonFunction->filterData($_POST['tableName']);
	    	$date 				=	date("Y-m-d H:i:s");
			
	    	// $imageHeight        =   ""; //leave it blank here
	    	// $imageWidth         =   ""; //leave it blank here
	    	$targetFolder 	 	=	$this->imagesTargetFolderName;
	       	$imageName 			=	""; //leave it blank here
	       	$image 				=	""; //leave it blank here
	    	// $imageHeight        =   $this->commonFunction->filterData($_POST['imageHeight']);
	    	// $imageWidth         =   $this->commonFunction->filterData($_POST['imageWidth']);

			$title 				=	$this->commonFunction->filterData($_POST['title']);
			$banner_url 		=	$this->commonFunction->filterData($_POST['banner_url']);

	    	$desp		        =	$_POST['short_desp'];
	    	$displayOrder 	 	=	$this->commonFunction->filterData($_POST['displayOrder']);
	    	$status			 	=	$this->commonFunction->filterData($_POST['status']);


			$banner_img           =   $this->commonFunction->filterData($_FILES['banner_img']['name']);
	    	$imageExtention    	=   pathinfo($banner_img, PATHINFO_EXTENSION);
	    	$imageExtensions    =  array("png","PNG","jpg","JPG","JPEG","jpeg");

	    	if(in_array($imageExtention, $imageExtensions) || $banner_img==null)
	    	{
	    		if($banner_img)
		    	{
		    		$file = $_FILES['banner_img'];
					$imageName .= $this->commonFunction->moveImage($targetFolder,$file,"banner_img");
		       	}
				
				$sql 	=	"INSERT INTO `$tableName` SET 
												
													title 	        = '$title',
													banner_url 	    = '$banner_url',
													short_desp 	    = '$desp',
													displayOrder 	= '$displayOrder',
													created_at   	= '$date',
													status 			= '$status'
													$imageName ";

													// print_r($sql);die;
	   		if(mysqli_query($this->power,$sql)) {echo 

				"success";}
	       	else{echo "error";}
	    }else
	{echo "fileProblem";}

		}

	
	    public function addBook(){
	    	if(session_id() == ""){session_start();}
			// print_r($_POST);die;

			// print_r($_FILES);die;



	    	$tableName          =   $this->commonFunction->filterData($_POST['tableName']);
	    	$date 				=	date("Y-m-d H:i:s");
			
	    	// $imageHeight        =   ""; //leave it blank here
	    	// $imageWidth         =   ""; //leave it blank here
	    	$targetFolder 	 	=	$this->imagesTargetFolderName;
	       	$imageName 			=	""; //leave it blank here
	       	$image 				=	""; //leave it blank here
	    	// $imageHeight        =   $this->commonFunction->filterData($_POST['imageHeight']);
	    	// $imageWidth         =   $this->commonFunction->filterData($_POST['imageWidth']);

	    	$heading 			=	$this->commonFunction->filterData($_POST['heading']);
	    	$pdate 				=	$this->commonFunction->filterData($_POST['post_date']);
			$title 				=	$this->commonFunction->filterData($_POST['title']);
	    	$burl 				=	$this->commonFunction->filterData($_POST['b_url']);
	    	$bio				=	$this->commonFunction->filterData($_POST['bio']);
	    	$desp		        =	$_POST['short_desp'];
	    	$displayOrder 	 	=	$this->commonFunction->filterData($_POST['displayOrder']);
	    	$status			 	=	$this->commonFunction->filterData($_POST['status']);

			$b_img              =   $this->commonFunction->filterData($_FILES['b_img']['name']);
	    	$imageExtention    	=   pathinfo($b_img, PATHINFO_EXTENSION);
	    	$imageExtensions    =  array("png","PNG","jpg","JPG","JPEG","jpeg");

	    	if(in_array($imageExtention, $imageExtensions) || $b_img==null)
	    	{
	    		if($b_img)
		    	{
		    		$file = $_FILES['b_img'];
					$imageName .= $this->commonFunction->moveImage($targetFolder,$file,"b_img");
		       	}
				
				$sql 	=	"INSERT INTO `$tableName` SET 
													heading 	    = '$heading',
													post_date 	    = '$pdate',
													title 	        = '$title',
													b_url 	        = '$burl',
													bio 	        = '$bio',
													short_desp 	    = '$desp',
													displayOrder 	= '$displayOrder',
													created_at   	= '$date',
													status 			= '$status'
													$imageName ";

													// print_r($sql);die;
	   		if(mysqli_query($this->power,$sql)) {echo 

				"success";}
	       	else{echo "error";}
	    }else
	{echo "fileProblem";}

		}
		
		
		
		
		
		
		public function addPages(){
	    	if(session_id() == ""){session_start();}
			// print_r($_POST);die;

			// print_r($_FILES);die;

	    	$tableName          =   $this->commonFunction->filterData($_POST['tableName']);
	    	$date 				=	date("Y-m-d H:i:s");
			
	    
	    	$targetFolder 	 	=	$this->imagesTargetFolderName;
	       	$imageName 			=	""; //leave it blank here
	       	$image 				=	""; //leave it blank here
	    
	    	$banner_heading 	=	$this->commonFunction->filterData($_POST['banner_heading']);
	    	$banner_title 		=	$this->commonFunction->filterData($_POST['banner_title']);
			$page_heading 		=	$this->commonFunction->filterData($_POST['page_heading']);
	    	$page_url 			=	$this->commonFunction->filterData($_POST['page_url']);

			$description		=	$_POST['description'];
			$type		     	=	$this->commonFunction->filterData($_POST['type']);

	    	$displayOrder 	 	=	$this->commonFunction->filterData($_POST['displayOrder']);
	    	$status			 	=	$this->commonFunction->filterData($_POST['status']);

			$page_img              =   $this->commonFunction->filterData($_FILES['page_img']['name']);
	    	$imageExtention    	=   pathinfo($page_img, PATHINFO_EXTENSION);
	    	$imageExtensions    =  array("png","PNG","jpg","JPG","JPEG","jpeg");

	    	if(in_array($imageExtention, $imageExtensions) || $page_img==null)
	    	{
	    		if($page_img)
		    	{
		    		$file = $_FILES['page_img'];
					$imageName .= $this->commonFunction->moveImage($targetFolder,$file,"page_img");
		       	}
				
				$sql 	=	"INSERT INTO `$tableName` SET 
													banner_heading 	= '$banner_heading',
													banner_title    = '$banner_title',
													page_heading 	= '$page_heading',
													page_url 	    = '$page_url',
													description 	= '$description',
													type 	        = '$type',

													displayOrder 	= '$displayOrder',
													created_at   	= '$date',
													status 			= '$status'
													$imageName ";

													// print_r($sql);die;
	   		if(mysqli_query($this->power,$sql)) {echo 

				"success";}
	       	else{echo "error";}
	    }else
	{echo "fileProblem";}

		}
		
		

}
?>
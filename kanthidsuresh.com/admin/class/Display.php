<?php

	class Display
	{	
		public $imagesTargetFolderName 	=	"../upload/dynamicImages/";
		public $dbc 						=	"";
		function __construct() 
		{
			// $this->dbc      = DatabaseConnections::connection();  			// connection function call using object
			$this->dbc      =  new DatabaseConnections();  			// connection function call using object
			$this->dbc      = $this->dbc->connection();  
	    }
		
		public function filterData($data)
		{
		    $data = trim($data);
		    $data = stripslashes($data);
		    $data = htmlspecialchars($data);
		    $data = mysqli_real_escape_string($this->dbc,$data);
		    return $data;
    	}

    	public function filterWithTrimRealEscape($data)
	    {
	    	$data = trim($data);
		    $data = mysqli_real_escape_string($this->dbc,$data);
		    return $data ;
	    } 

		private function fetchAll($query){																	// Fetching all rows
	    	$data  = mysqli_query($this->dbc,$query);
			return mysqli_fetch_all($data,MYSQLI_ASSOC); 
		}

		public function childInfo($parent_table_id,$childTableName,$columnInWhichParentIdIsStored)				// Fetching SUb-menu records with Parent-menu
		{
        	$query = "SELECT * FROM `$childTableName` where `$columnInWhichParentIdIsStored` = '$parent_table_id' and isDeleted='0' and status='1' ORDER BY displayOrder";
        	return $this->fetchAll($query);
    	}

		private function fetchOne($query){																	// Fetching One row
	    	$data  = mysqli_query($this->dbc,$query);
			return mysqli_fetch_assoc($data); 
		}

		public function tableById($id,$tableName)
		{
		    $query = "SELECT * FROM `$tableName` WHERE id ='$id' AND isDeleted='0'";						// Fetching one row with id,isDeleted
			return $this->fetchOne($query);
		}

		public function tableByIdActiveStatus($id,$tableName)												 // Fetching one row with id,isDeleted,ActiveStatus
		{
		    $query = "SELECT * FROM `$tableName` WHERE id ='$id' AND isDeleted='0' AND status = '1' ";
			return $this->fetchOne($query);
		}


		public function countingNotDeletedRows($tableName)
		{
			$query = "SELECT * FROM `$tableName` WHERE isDeleted='0'";
	    	$data  = mysqli_query($this->dbc,$query);
	        $countingNotDeletedRows  = mysqli_num_rows($data); 
	    	return $countingNotDeletedRows;
		}

		public function countingNotDeletedRowsWithActiveStatus($tableName)
		{
			$query = "SELECT * FROM `$tableName` WHERE isDeleted='0' AND status='1'";
	    	$data  = mysqli_query($this->dbc,$query);
	        $countingNotDeletedRows  = mysqli_num_rows($data); 
	    	return $countingNotDeletedRows;
		}

		public function countingNotDeletedRowsWithStatus($tableName,$status)
		{
			$query = "SELECT * FROM `$tableName` WHERE isDeleted='0' AND status='$status'";
	    	$data  = mysqli_query($this->dbc,$query);
	        $countingNotDeletedRows  = mysqli_num_rows($data); 
	    	return $countingNotDeletedRows;
		}

		public function countingAllRows($tableName)
		{
			$query = "SELECT * FROM `$tableName`";
	    	$data  = mysqli_query($this->dbc,$query);
	        $countingAllRows  = mysqli_num_rows($data); 
	    	return $countingAllRows;
		}
	

		
		
}
?>

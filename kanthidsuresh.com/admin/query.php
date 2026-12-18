<?php
if(session_id()==""){session_start();}
date_default_timezone_set("Asia/Kolkata");
  include       'class/DatabaseConnections.php' ;
  include       'class/Common.php' ;
  include       'class/Add.php' ;
  include       'class/Update.php' ;
  include       'class/Display.php' ;

//   $dbc     			 	    = DatabaseConnections::connection();  			// connection function call using object

$dbc      =  new DatabaseConnections();  			// connection function call using object


  $commonFunctions         	=   new Common();
  $add                  	=   new Add();
  $display           		=   new Display();
  $update                   =   new Update();
	$operation="";
	$id="";
	$statusValue="";
	$redirectPageName="";
	$tableName="";
	$parmanentDeleteDetails="";
if(isset($_REQUEST['operation'])){
	$operation					=	@$_REQUEST['operation'];
	$id							=	@$_REQUEST['id'];
	$tableName					=	@$_REQUEST['tableName'];
	$statusValue				=	@$_REQUEST['statusValue'];
	$redirectPageName         	=   @$_REQUEST['redirectPageName'];
	$parmanentDeleteDetails     =   @$_REQUEST['parmanentDeleteDetails'];
}

switch($operation)
{

########################   COMMON OPERATIONS START   ########################################	

	case 'statusAction':
	$commonFunctions->statusAction($id,$tableName,$statusValue); // On listing page
	break;

	case 'deleteDetails':
	$commonFunctions->deleteDetails($id,$tableName,$parmanentDeleteDetails);
	break;

	case 'deleteMultiple':
	$commonFunctions->deleteMultiple();
	break;

	

	case 'login' :
	$commonFunctions->checkLoginOperation();
	break;

	case 'logout' :
	$commonFunctions->checkLogoutOperation();
	break;

	case 'updateDisplayOrder' :
	$commonFunctions->updateDisplayOrder();
	break;
	
	case 'registrationStatus':
	$commonFunctions->registrationStatus(); // On listing page
	break;

##################  ADD OPERATIONS  START  #####################

	
	case 'addBanner' :	
	$add->addBanner();	
	break;

	case 'addBook' :	
	$add->addBook();	
	break;
	
	case 'addPages' :	
	$add->addPages();	
	break;

	
##################   UPDATE  OPERATIONS  START  #####################

	case 'editBanner' :	
	$update->editBanner();	
	break;
	
	case 'editBook' :	
	$update->editBook();	
	break;

    case 'editPages' :	
	$update->editPages();	
	break;


}
?>
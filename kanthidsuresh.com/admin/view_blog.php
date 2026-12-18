<?php include 'include/header.php'; ?>
<?php  


	error_reporting(E_ALL);

		ini_set('display_errors', 1);

  $trimaddEditPageName                       = trim("add edit blog");
  $multipleSpaceRemoveaddEditPageName        = preg_replace('!\s+!', ' ', $trimaddEditPageName);
  $addEditPageName                           = str_replace(" ","_",$multipleSpaceRemoveaddEditPageName);

  $deleteButtonName                           = "Delete";

  $editButtonName                             = "Edit"; 

  $notDeleteMultipleId                        = array();//Don't disable this variable,leave it blank if not in work.
  $deleteMultiple                             = "Yes";  

  $idNotShowDeleteButton                      = array();//Don't disable this variable,leave it blank if not in work.
  $parmanentDeleteDetails                     = "no";//for parmanent delete details type yes else no or leave it blank 

  $addNewDetailsButtonName                    = ucwords("blog");  

  $pageHeading                                = "blog";

  $trimTableName                              = trim("blogs");
  $multipleSpaceReplacingTableName            = preg_replace('!\s+!', ' ', $trimTableName);
  $tableName                                  = str_replace(" ","_",$multipleSpaceReplacingTableName); 

  $fetchingDataOrderBy                        = "id"; 

  $ASC_or_DESC                                = "DESC";  
  
  if(isset($tableName) && isset($fetchingDataOrderBy))
  {
    $fetchedData       =      $commonFunctions->tableByOrderAscDescStatus($fetchingDataOrderBy,$tableName,$ASC_or_DESC,"");
    
    

    $new = json_encode($fetchedData);


    // echo "<pre>";
    // echo $new;

    file_put_contents("address_data.json", $new);

  }
?>



<div class="right_col" role="main">         
  <div class="clearfix"></div>  
  <div class="row">             
    <div class="col-md-12 col-sm-12 col-xs-12">
      <div class="x_panel">
        <div class="x_title">
          <h2 class="pull-left"><?php if(isset($pageHeading)){ echo ucwords($pageHeading) ; } ?>  &nbsp;&nbsp;<span id="idMsg" style="margin-left: 6px;font-size: 15px;"></span>
           <span><?php $commonFunctions->sessionMessage("message");?> </span>
          </h2>
          <?php if(isset($addNewDetailsButtonName)) : ?>
            <ul class="nav navbar-right panel_toolbox">
              <li><button class="btn btn-success btn-sm" onclick="location.href='<?=$addEditPageName;?>.php';" style="background: #337ab7;" >Add New <?php if(isset($addNewDetailsButtonName)){ echo $addNewDetailsButtonName." "; } ?><i class="fa fa-plus"></i></button>
              </li>
              <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
            </ul>
          <?php endif ; ?>
          <div class="clearfix"></div>
        </div>


        <!-- <button  type="button"  download = $new>Export Table Data To Excel File</button> -->

        <div class="x_content">
          
          <form id="deleteMultiple" name="deleteMultiple" method="post">
            <input type="hidden" id="multipleDeleteUrl" name="multipleDeleteUrl" value="query.php?operation=deleteMultiple">
            <input type="hidden" id="tablet" name="tablet" value="<?php if(isset($tableName) && !empty($tableName)) {echo $tableName;}?>">
            <table id="datatable-keytable" class="table table-hover table-bordered table-responsive">
              <thead>
                <tr>
                  <?php if(isset($deleteMultiple) && strtolower($deleteMultiple) == "yes") :?><th style="width: 70px;"><button type="submit" style="margin-left: 0;" class="btn btn-danger btn-xs" id="btnSubmit" name="btnSubmit" ><input type="checkbox" id="checkAl">&nbsp;<i class="glyphicon glyphicon-trash" aria-hidden="true"></i>&nbsp;All</button></th><?php endif;?>
                  <th style="width: 47px">Sr. No.</th>
                  <th>Name</th>
                  <th>Post Date</th>
                  <th>Display Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if($fetchedData): ?>
                  <?php $i=0;foreach($fetchedData as $fetchedLists) : $i++; 
                  
                    //   print_r($fetchedData);die;

                  
                  ?>
                    <tr>
                      <?php if(isset($deleteMultiple) && strtolower($deleteMultiple) == "yes") : ?>
                          <td>
                        <?php if(! in_array($fetchedLists['id'],$notDeleteMultipleId)) : ?>
                            <input type="checkbox" id="multipleDelete" style="width: 100px;height: 18px;" name="multipleDelete[]" value="<?php echo $fetchedLists['id'];?>">
                        <?php endif ; ?>
                          </td>
                      <?php endif ; ?>

                      <td><?php echo $i; ?></td>
                       
                      <td><?php echo $fetchedLists['title']; ?></td> 

                      <td>
                      <?php echo $fetchedLists['post_date']; ?>
                      </td> 

                      <td>
                        <?php if($fetchedLists['status']==1):?>
                          <a onclick="statusAction('<?= $fetchedLists['id'];?>','<?= $tableName;?>','<?= $fetchedLists['status'];?>')" class="btn btn-success btn-xs " style="background: #448e63"><i class="fa fa-home"  aria-hidden="true"></i> Active</a>
                        <?php else: ?>
                          <a  onclick="statusAction('<?= $fetchedLists['id'];?>','<?= $tableName;?>','<?= $fetchedLists['status'];?>')" class="btn btn-danger btn-xs" ><i class="fa fa-home"  aria-hidden="true"></i> Inactive</a>
                        <?php endif; ?>
                      </td>

                      <td>
                        <?php if(isset($editButtonName)) : ?>
                          <a href="<?=$addEditPageName?>.php?id=<?= $fetchedLists['id'];?>"  class="btn btn-primary btn-xs"> <i class="glyphicon glyphicon-edit" aria-hidden="true"></i> <?= $editButtonName ?>
                          </a>
                        <?php endif ; ?>&nbsp;
                        <?php if(! in_array($fetchedLists['id'],$idNotShowDeleteButton)) : ?>
                          <?php if(isset($deleteButtonName) && $fetchedLists['status']=="0") : ?>
                            <a  onclick="deleteDetails('<?= $fetchedLists['id'];?>','<?= $tableName;?>','<?= $parmanentDeleteDetails;?>')" class="btn btn-danger btn-xs">
                              <i class="glyphicon glyphicon-trash" aria-hidden="true"></i> <?=$deleteButtonName?> 
                            </a>
                          <?php endif; ?> 
                        <?php endif; ?>
                      </td> 

                    </tr>                        
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
              <thead>
                <tr>
                  <?php if(isset($deleteMultiple) && strtolower($deleteMultiple) == "yes") :?><th style="width: 70px;">Delete Multiple</th><?php endif;?>
                  <th style="width: 47px">Sr. No.</th>
                  <th>Title</th>
                  <th>Post Date</th>
                  <th>Display Status</th>
                  <th>Action</th>
                </tr>
              </thead>
            </table>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include('include/footer.php');?>
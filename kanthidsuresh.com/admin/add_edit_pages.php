<?php include'include/header.php';

$required                               = "required";
$requiredSymbol                         = "<span style='color:red'>*</span>";
$buttonName                             = "Submit";
$pageHeading                            = "page";

$trimlistingpageName                    = trim("view pages");  // write page name adding with view
$multipleSpaceReplacingListingPageName  = preg_replace('!\s+!', ' ', $trimlistingpageName);
$listingPageName                        = str_replace(" ","_",$multipleSpaceReplacingListingPageName);

$forDigitsOnly                          = "onkeypress='return event.charCode>=48 && event.charCode<=57'";

$trimTableName                          = trim("pages");
$multipleSpaceReplacingTableName        = preg_replace('!\s+!', ' ', $trimTableName);
$tableName                              = str_replace(" ","_",$multipleSpaceReplacingTableName);
$fetchingDataOrderBy                    = "id"; 

$ASC_or_DESC                            = "DESC";  




if(isset($_GET['id']))
{
  $id             =  $_GET['id'];
  $url            =  'query.php?id='.$id.'&operation=editPages'; 
  $recordsData    =  $commonFunctions->tableByIdStatus($id,$tableName,"");
  $required       =  "";
  $buttonName     =  "Update";
}
else
{
  $url = 'query.php?operation=addPages' ;
}

?>



  
<div class="right_col" role="main">
  <div class="">
    <div class="clearfix"></div>
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_title">
            <h2 class="col-md-3">
            <?php if(isset($recordsData)){ echo "Update ".ucwords($pageHeading) ; } else{ echo "Add ".ucwords($pageHeading) ; } ?>
            </h2>
            <span id="idMsg" style='font-size:150%' ></span>
            <?php if(isset($listingPageName)) : ?> 
              <ul class="nav navbar-right panel_toolbox">
                <li><button class="btn btn-primary btn-sm" onclick="location.href='<?=$listingPageName?>.php';" ><i class="fa fa-hand-o-left"  style="font-size:18px";></i>
                  Go To Listing Page</button>
                </li>
                <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
              </ul> 
            <?php endif ; ?>                            
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
                                                <!--            FORM START         -->     
            <form id="formSubmit" class="form-horizontal form-label-left"  method="post" enctype="multipart/form-data">

              <span id="loader" style="position: absolute;left: 31%;top: 4%;background: #fff;z-index: 9999; width: 30%;display: block;box-shadow: 0 0 30px #656565;border-radius: 8px;opacity: .5;"></span>   <!-- Loading Image -->

             <?php if(isset($id)){ ?> <input type="hidden" id="id"  name="id" value="<?=$id?>" /> <?php }?>
             <?php if(isset($imageHeight)){ ?> <input type="hidden" id="imageHeight"  name="imageHeight" value="<?=$imageHeight?>" /> <?php }?>
             <?php if(isset($imageWidth)){ ?> <input type="hidden" id="imageWidth"  name="imageWidth" value="<?=$imageWidth?>" /> <?php }?>
              <input type="hidden" id="tableName"  name="tableName" value="<?=$tableName?>" />
              <input type="hidden" id="submitUrl"  name="submitUrl" value="<?php if(isset($url)){ echo $url ; } ?>" />

                <div class=" form-group">
                  <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Banner Heading : 
                    <?php if(isset($requiredSymbol)){ echo $requiredSymbol ; } ?> 
                  </label>
                  <div class="col-md-6 col-sm-6 col-xs-12">
                      <input id="banner_heading" 
                        <?php if(isset($required)){ echo $required ; } ?> 
                        value="<?php if(isset($recordsData)){ echo $recordsData['banner_heading']; } ?>" type="text"  name="banner_heading"  class=" form-control col-md-7 col-xs-12"
                      >
                  </div>
                </div>


                <div class=" form-group">
                  <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Banner Title : 
                    <?php if(isset($requiredSymbol)){ echo $requiredSymbol ; } ?> 
                  </label>
                  <div class="col-md-6 col-sm-6 col-xs-12">
                      <input id="banner_title" 
                        <?php if(isset($required)){ echo $required ; } ?> 
                        value="<?php if(isset($recordsData)){ echo $recordsData['banner_title']; } ?>" type="text"  name="banner_title"  class=" form-control col-md-7 col-xs-12"
                      >
                  </div>
                </div>


                <div class=" form-group">
                  <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Page Heading : 
                    <?php if(isset($requiredSymbol)){ echo $requiredSymbol ; } ?> 
                  </label>
                  <div class="col-md-6 col-sm-6 col-xs-12">
                      <input id="page_heading" 
                        <?php if(isset($required)){ echo $required ; } ?> 
                        value="<?php if(isset($recordsData)){ echo $recordsData['page_heading']; } ?>" type="text"  name="page_heading"  class=" form-control col-md-7 col-xs-12 getpageName"
                      >
                  </div>
                </div>


                <div class=" form-group">
                  <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Page Url : 
                    <?php if(isset($requiredSymbol)){ echo $requiredSymbol ; } ?> 
                  </label>
                  <div class="col-md-6 col-sm-6 col-xs-12">
                      <input id="setpageName"  
                        <?php if(isset($required)){ echo $required ; } ?> 
                        value="<?php if(isset($recordsData)){ echo $recordsData['page_url']; } ?>" type="text"  name="page_url"  class=" form-control col-md-7 col-xs-12 getpageName"
                      >
                  </div>
                </div>


                <div class=" form-group">
                  <label class="control-label col-md-3 col-sm-3 col-xs-12" for="zcode">Image : 
                    <?php if(isset($requiredSymbol)){ echo $requiredSymbol ; } ?> 
                  </label>
                  <div class="col-md-6 col-sm-6 col-xs-12">
                      <input id="page_img" 
                        <?php if(isset($required)){ echo $required ; } ?> 
                        value="<?php if(isset($recordsData)){ echo $recordsData['page_img']; } ?>" type="file"  name="page_img"  class=" form-control col-md-7 col-xs-12"
                      >
                      <?php if(isset($recordsData)) :?>
                      <img src="<?php if(isset($recordsData) && $recordsData['page_img']!= ""){ echo "$dynamicImageTargetFolder".$recordsData['page_img']; } else{ echo "$staticImageTargetFolder"."admin.png"; }?>" style="height:50%; width:50%;" class="img-thumbnail"  title="<?php if(isset($recordsData)){echo $recordsData['page_img'];}else{echo "Demo Image";}?>" >
                    <?php endif;?>


                  </div>
                  
                </div>

                <div class=" form-group">
                  <label class="control-label col-md-3 col-sm-3 col-xs-12" for="short_desp">Description : <?php if(isset($requiredSymbol)){ echo $requiredSymbol ; } ?> 
                  </label>
                  <div class="col-md-6 col-sm-6 col-xs-12">
                      <textarea id="description" style="height: 100px;" required="" type="text"  name="description"  class=" form-control col-md-7 col-xs-12 editor"><?php if(isset($recordsData)){ echo $recordsData['description']; } ?></textarea>
                    </div>
                </div>
                
                 <div class=" form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="type">Type: <?php if(isset($requiredSymbol)){ echo $requiredSymbol ; } ?></span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                      <select id="type" name="type" class="form-control col-md-7 col-xs-12" <?php if(isset($required)){ echo $required ; } ?> >
                        <option value="designing" <?php if(isset($recordsData) && $recordsData['type']=='designing'){ echo "selected"; } ?>>Designing</option>
                        <option value="development" <?php if(isset($recordsData) && $recordsData['type']=='development'){ echo "selected"; } ?>>Development</option>
                        <option value="seo" <?php if(isset($recordsData) && $recordsData['type']=='seo'){ echo "selected"; } ?>>Seo</option>
                        <option value="digital" <?php if(isset($recordsData) && $recordsData['type']=='digital'){ echo "selected"; } ?>>Digital Marketing</option>

                      </select>                        
                    </div>
                </div>


                <div class=" form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="Display Status">Display Status: <?php if(isset($requiredSymbol)){ echo $requiredSymbol ; } ?></span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                      <select id="status" name="status" class="form-control col-md-7 col-xs-12" <?php if(isset($required)){ echo $required ; } ?> >
                        <option value="1" <?php if(isset($recordsData) && $recordsData['status']=='1'){ echo "selected"; } ?>>Active</option>
                        <option value="0" <?php if(isset($recordsData) && $recordsData['status']=='0'){ echo "selected"; } ?>>Inactive</option>
                      </select>                        
                    </div>
                </div>
                
               
                <div class=" form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="displayOrder">Display order:
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                      <input id="displayOrder" <?php if(isset($forDigitsOnly)){echo $forDigitsOnly;}?> min="0" step="1.0" value="<?php if(isset($recordsData)){ echo $recordsData['displayOrder']; } ?>" type="text"  name="displayOrder"  class=" form-control col-md-7 col-xs-12">
                    </div>
                </div>

              <div class="ln_solid"></div>

              <div class="form-group">
                <div class="col-md-6 col-md-offset-3">
                  <?php if(!isset($recordsData)): ?> <input  type="reset" style="float:right;" class="btn btn-danger" value="Reset"><?php endif ?>
                  <input id="btnSubmit" value="<?php echo $buttonName; ?>" style="background: #275a3c;float:right;" name="btnSubmit" type="submit" class="btn btn-success">
                </div>
              </div>

            </form>

                                                <!--            FORM END         -->
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>

<script>
var pdfID;
$('.getpageName').keyup(function() { 
pdfID = this.value; 
pdfID = pdfID.replace(/ /gi,'-');
pdfID=pdfID.toLowerCase();
$("#setpageName").val(pdfID);


});
</script>
<?php include('include/footer.php'); ?>
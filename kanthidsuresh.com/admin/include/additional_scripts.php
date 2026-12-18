<script type="text/javascript">
  $('.editor').each(function(value){
    CKEDITOR.replace(this.id,
    {
      filebrowserBrowseUrl      : 'ckfinder/ckfinder.html',
      filebrowserImageBrowseUrl : 'ckfinder/ckfinder.html?type=Images',
      filebrowserFlashBrowseUrl : 'ckfinder/ckfinder.html?type=Flash',
      filebrowserUploadUrl      : 'ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
      filebrowserImageUploadUrl : 'ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
      filebrowserFlashUploadUrl : 'ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
    });
  });     
</script>

<script type="text/javascript">
function updateDisplayOrder(displayOrder,LinkedFileId,tableName)
{
  if(displayOrder!="")
  {
    $.ajax({
        type : "POST",
        url  : "query.php?operation=updateDisplayOrder",
        data : {"displayOrder":displayOrder,"LinkedFileId":LinkedFileId,"tableName":tableName},      
        cache: false,             // To unable request pages to be cached     

        success:function(result)
        { 
          if(result.trim()=="updateDisplayOrder")
          {
            document.getElementById("idMsg").innerHTML="Display Order has been Updated.";
            document.getElementById("idMsg").style.color = "green";
            setTimeout(function() {$('#idMsg').fadeOut('slow');}, 8000);
            setTimeout(function() {$('#idMsg').fadeIn('fast');}, 0000);
          }
          if(result.trim()=="error")
          {
            document.getElementById("idMsg").innerHTML="Sorry, something went wrong there. Please try again.";
            document.getElementById("idMsg").style.color = "red";
            setTimeout(function() {$('#idMsg').fadeOut('slow');}, 100000);
            setTimeout(function() {$('#idMsg').fadeIn('fast');}, 0000);
          }
        }
    });
  }        
}
</script>


<script>
  $(".calenderPicker").datepicker({ 
    autoclose: true, 
    todayHighlight: true
  });
</script>

<script>
$("#checkAl").click(function () {
$('input:checkbox').not(this).prop('checked', this.checked);
});
</script>

<script type="text/javascript">
function deleteDetails(id=null,tableName=null,parmanentDeleteDetails=null)
{
  swal({
    text: "Are you sure you want to delete the same ! It will be parmanently deleted?",
    type: "warning",
    showCancelButton: true,
    closeOnConfirm: false,
    showLoaderOnConfirm: false,
    html: false,
    allowOutsideClick : false
  }).then(function(){

    $.ajax({
      type : "POST",
      url  : "query.php?operation=deleteDetails",
      data : {'id':id,'tableName':tableName,'parmanentDeleteDetails':parmanentDeleteDetails},
      cache: false,             // To unable request pages to be cached
      success:function(result)
      {
        if(result.trim()=="deleted")
        {
          swal({
            text: "Details deleted successfully which you have selected.",
            type: "success",
            showCancelButton: false,
            closeOnConfirm: true,
            showLoaderOnConfirm: false,
            html: false,
            allowOutsideClick : false,
          }).then(function(){
              location.reload(); 
            });
        }
        if(result.trim()=="notDeleted")
        {
          swal({
            text: "Sorry, something went wrong there. Please try again.",
            type: "info",
            showCancelButton: false,
            closeOnConfirm: true,
            showLoaderOnConfirm: false,
            html: false,
            allowOutsideClick : false,
          }).then(function(){
            location.reload();
          });
        }
      }
    });
  });
}
</script>

<script type="text/javascript">
$("#deleteMultiple").on("submit",function(event){
  event.preventDefault();
  var myUrl  =  $("#multipleDeleteUrl").val();
  swal({
    text: "Are you sure you want to delete the same ! It will be parmanently deleted?",
    type: "warning",
    showCancelButton: true,
    closeOnConfirm: false,
    showLoaderOnConfirm: false,
    html: false,
    allowOutsideClick : false
  }).then(function(){

    $.ajax({
      type : "POST",
      url  : myUrl,
      data : $("#deleteMultiple").serialize(),
      cache: false,             // To unable request pages to be cached
      success:function(result)
      {
        console.log(result);
        if(result.trim()=="multipleDelete")
        {
          swal({
            text: "Details deleted successfully which you have selected.",
            type: "success",
            showCancelButton: false,
            closeOnConfirm: true,
            showLoaderOnConfirm: false,
            html: false,
            allowOutsideClick : false,
          }).then(function(){
              location.reload(); 
            });
        }

        else if(result.trim()=="noBlank")
        {
          swal({
            text: "Atleast one value should be checked.",
            type: "info",
            showCancelButton: false,
            closeOnConfirm: true,
            showLoaderOnConfirm: false,
            html: false,
            allowOutsideClick : false,
          });
        }

        else if(result.trim()=="error")
        {
          swal({
            text: "Sorry, something went wrong there. Please try again.",
            type: "error",
            showCancelButton: false,
            closeOnConfirm: true,
            showLoaderOnConfirm: false,
            html: false,
            allowOutsideClick : false,
          }).then(function(){
            location.reload();
          });
        }
      }
    });
  });
});
</script>

<script type="text/javascript">
function statusAction(id=null,tableName=null,statusValue=null)
{
  $.ajax({
    type : "POST",
    url  : "query.php?operation=statusAction",
    data : {'id':id,'tableName':tableName,'statusValue':statusValue},
    cache: false,             // To unable request pages to be cached
    success:function(result)
    {
      if(result.trim()=="success")
      {
          window.setTimeout(function(){location.reload()},100)
      }
      else if(result.trim()=="error")
      {
          window.setTimeout(function(){location.reload()},100)
      }
      else
      {
        swal({
          text: "Sorry, something went wrong there. Please try again.",
          type: "info",
          showCancelButton: true,
          closeOnConfirm: true,
          showLoaderOnConfirm: false,
          html: false,
          allowOutsideClick : false,
        }).then(function(){
          location.reload();
        });
      }
    }
  });
  return false;
}
</script>


<script type="text/javascript">
 
  $('#formSubmit').on('submit',function(eventForStopForm)
  { 
    $('html, body').animate({scrollTop: $("#loader").offset().top}, 1000);

    $("#loader").html("<img src='staticImages/loader.gif' style='width: 154px; margin: 0 0 0 90px;padding: 40px 0;' />");
      document.getElementById("btnSubmit").disabled = true;

    // CK Editor Reload the editor after submition successfully
    for ( instance in CKEDITOR.instances )
    {
      CKEDITOR.instances[instance].updateElement();
    }
      // To Display progress bar

      var myUrl = $("#submitUrl").val();
      var formData = new FormData(formSubmit); 

      $.ajax({
        type : "POST",
        url  : myUrl,
        data : formData,      
        contentType: false,       // The content type used when sending data to the server.
        cache: false,             // To unable request pages to be cached
        processData:false,        
        // async: false,

        success:function(result)
        { 
          console.log(result);


          
          if(result.trim()=="success")
          {
            $("#loader").html("");
            document.getElementById('formSubmit').reset();
            document.getElementById("btnSubmit").disabled = false; 
            swal({
              text: "Your data has been Added.",
              type: "success",
              showCancelButton: false,
              closeOnConfirm: false,
              showLoaderOnConfirm: false,
              html: false,
              allowOutsideClick : false,
            }).then(function(){
              location.reload();
            });
          }
          else if(result.trim()=="successFileLinked")
          {
            $("#loader").html("");
            document.getElementById("btnSubmit").disabled = false; 
            swal({
              text: "Your data has been Added.",
              type: "success",
              showCancelButton: false,
              closeOnConfirm: false,
              showLoaderOnConfirm: false,
              html: false,
              allowOutsideClick : false,
            }).then(function(){
              location.reload();
            });
          }
         else if(result.trim()=="updateSuccess")
          {
            $("#loader").html("");
            document.getElementById("btnSubmit").disabled = false; 
            swal({
              text: "Your data has been Updated Successfully.",
              type: "success",
              showCancelButton: false,
              closeOnConfirm: false,
              showLoaderOnConfirm: false,
              html: false,
              allowOutsideClick : false,
            }).then(function(){
                location.reload();
              });

          }
          else if(result.trim()=="sentMail")
          {
            $("#loader").html("");
            document.getElementById('formSubmit').reset();
            document.getElementById("btnSubmit").disabled = false; 
            swal({
              text: "Your Mail has been Sent.",
              type: "success",
              showCancelButton: false,
              closeOnConfirm: false,
              showLoaderOnConfirm: false,
              html: false,
              allowOutsideClick : false,
            }).then(function(){
                location.reload();
              });

          }

          else if(result.trim()=="fileProblem")
          {
            $("#loader").html("");
            document.getElementById("btnSubmit").disabled = false; 
            swal({
              text: "Select Only requested file.",
              type: "info",
              showCancelButton: false,
              closeOnConfirm: false,
              showLoaderOnConfirm: false,
              html: false,
              allowOutsideClick : false,
            });
          }
          else if(result.trim()=="settingUpdateSuccess")
          {
            $("#loader").html("");
            document.getElementById("btnSubmit").disabled = false; 
            swal({
              text: "Your data has been Updated Successfully.",
              type: "success",
              showCancelButton: false,
              closeOnConfirm: false,
              showLoaderOnConfirm: false,
              html: false,
              allowOutsideClick : false,
            }).then(function(){
                location.reload();
              });
          }

        else if(result.trim()=="error")
          {

            // alert("error occured"); //===Show Error Message====

             $("#loader").html("");
              document.getElementById("btnSubmit").disabled = false; 
              swal({
              text: "Sorry, something went wrong there. Please try again.",
              type: "error",
              showCancelButton: true,
              closeOnConfirm: false,
              showLoaderOnConfirm: false,
              html: false,
              allowOutsideClick : false,
            });
          }

          else if(result.trim()=="dataBlank")
        {
          $("#loader").html("");
          document.getElementById("btnSubmit").disabled = false;
          swal({
            text: "Atleast one value should be field.",
            type: "info",
            showCancelButton: false,
            closeOnConfirm: true,
            showLoaderOnConfirm: false,
            html: false,
            allowOutsideClick : false,
          });
        }

          else if(result.trim()=="errorMail")
          {
             $("#loader").html("");
            document.getElementById("btnSubmit").disabled = false; 
            swal({
              text: "Your Mail has not been Sent ! Please try again.",
              type: "error",
              showCancelButton: false,
              closeOnConfirm: false,
              showLoaderOnConfirm: false,
              html: false,
              allowOutsideClick : false,
            });
          }
          else
          {


            $("#loader").html("");
            document.getElementById("btnSubmit").disabled = false; 
            swal({
              text: "Sorry, something went wrong there. Please try again.",
              type: "error",
              showCancelButton: false,
              closeOnConfirm: false,
              showLoaderOnConfirm: false,
              html: false,
              allowOutsideClick : false,
            });
          }
          $('html, body').animate({ scrollTop: 0 }, 'fast');
        }
      });
      eventForStopForm.preventDefault();   
  });   
</script>

<script type="text/javascript">
function registrationStatus(id=null,tableName=null,statusValue=null)
{
//   alert('Hello Uday');
  // event.preventDefault();
  $.ajax({
    type : "POST",
    url  : "query.php?operation=registrationStatus",
    data : {'id':id,'tableName':tableName,'statusValue':statusValue},
    cache: false,             // To unable request pages to be cached
    success:function(result)
    {
      console.log(result);
      if(result.trim()=="success")
      {
          // window.setTimeout(function(){
            location.reload();
          // },100)
      }
      else if(result.trim()=="error")
      {
          // window.setTimeout(function(){
            location.reload();
          // },100)
      }
      else
      {
        swal({
          text: "Sorry, something went wrong there. Please try again.",
          type: "info",
          showCancelButton: true,
          closeOnConfirm: true,
          showLoaderOnConfirm: false,
          html: false,
          allowOutsideClick : false,
        }).then(function(){
          location.reload();
        });
      }
    }
  });
    event.preventDefault();
  // return false;


     // $.ajax({

     //      type : 'POST',

     //      url  : "SendMail.php?operation=approved",

     //      data : {'id':id,'tableName':tableName,'statusValue':statusValue},

     //      // dataType:'json',

     //      success: function(result){

     //         // console.log(result);
     //          if(result.trim()=='successMail')

     //          {
     //            swal('Thank You',"Your Account is Activated",'success').then(function(){

     //              location.reload();

     //            });

     //          }

     //        else

     //          {

     //            swal('Error','Something went wrong.Please try again.','warning');

           

     //          }

     //      }

     //  });

}
</script>
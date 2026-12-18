(function ($,modalId) {
	var modelDom = $('#' + modalId);
	modelDom.on('shown.bs.modal', function (e) {
		var PostId = e.relatedTarget.id;
		var loading = '<div id="inifiniteLoader" class="bttn-area clearfix"><a class="bttn" href="#">Loading</a></div>';
		modelDom.find(".modal-body").append(loading);

		getSoundCloud (PostId,function( data )  {
			console.log(data);
			modelDom.find(".modal-body").empty();
			modelDom.find(".modal-body").append(data);

		  },function(  error ) {

		  }); //getSoundCloud ends here
		
	  });

	modelDom.on('hidden.bs.modal', function () {
    			formData ='';
    			modelDom.find(".modal-body").empty();
    			console.log("MOdel Closed");
  		});		



	function getSoundCloud (id,showSuccess,showError){
		var data ={
			"action":"soundCloudFetchItem",
			"post_id":id
		}
		$.ajax({
			type: "POST",
			url: ajaxurl,
      //dataType: 'json',
      data: data,
      success: function(data) {
      	showSuccess(data);
      },
      error: function(error) {
      	showError(error);
      }
       });
	} //getSoundCloud ends here
})(jQuery,'mannKiModal');



jQuery(document).ready(function() {
	wow = new WOW(
{
	mobile: false
});
	wow.init();
});

jQuery(document).ready(function(){
  jQuery('.bxslider').bxSlider({
  mode: 'fade',
  infiniteLoop: true,
  hideControlOnEnd: true,
  auto: true
});
});

jQuery(document).ready(function(){
	jQuery('.toggleBar').click(function(e){    
		     jQuery('html').toggleClass('noScroll');
		     jQuery('#toggleMenu').slideToggle();        
	});	
 jQuery('.toggleBar').keyup(function (e) {
   if (e.keyCode == 9) {
       jQuery('#toggleMenu').slideToggle();  
        e.preventDefault();
        return false;
    }
 });

  jQuery('.close-menu').keyup(function (e) {
   if (e.keyCode == 9) {
        jQuery('#toggleMenu').slideUp();
        jQuery('.skip_to_main a').focus();
        e.preventDefault();
        return false;
    }
 });
jQuery( "#toggleMenu ul li a" ).each(function( index ) {
          var blank_link=jQuery(this).attr('href');
          if(blank_link=='#'){
          jQuery(this).removeAttr("href").addClass('no-hover');
          }
      });
	//sm height
	if(jQuery( window ).width() > 500){
		jQuery('.info-wrapper .info-block-1').height(900);
		jQuery('.info-wrapper .info-block-2').height(900);
		jQuery('.info-wrapper .info-block-3').height(900);
	}
	
	//
	
});

//<![CDATA[
jQuery(function ()
{
jQuery('table').wrap('<div class="scroll-container"></div>');
});
//]]>

//
jQuery(document).ready(function(){
  jQuery(".wwm_socialshare_imagewrapper .wwm_social_share li").live("click",function(e)
            {e.preventDefault();execute_wwmfun(this);});
  jQuery(".gallery-share a").live("click",function(e)
            {
              e.preventDefault();
              var link,title,t,pageURL,imageUrl;
              t = jQuery(this);
              link =  document.location.href;
              imageUrl = t.attr('href');
              title = t.attr('title');
              if(t.hasClass("wwm_facebook")){
                 pageURL = 'https://www.facebook.com/dialog/feed?app_id=1589276984617635&link='+encodeURIComponent(link)+'&name='+title+'&redirect_uri='+encodeURIComponent(link)+'&picture='+imageUrl+'';                 
                }
              if(t.hasClass("wwm_twitter")){
                 var id  = t.attr('id');                 
                 tweeterNewsImageShare(id);  
                 return;              
                }
              if(t.hasClass("wwm_gplus")){
                 pageURL = 'https://plus.google.com/share?url='+imageUrl+'';                 
                }
              if(t.hasClass("wwm_linked")){
                 pageURL = 'https://www.linkedin.com/shareArticle?mini=true&url='+imageUrl+'';
                }
               PopupSocialMediaShare(pageURL, "Share","580", "600");            
              //PopupSocialMediaShare(pageURL, title, w, h)
            });

  jQuery('.slider1').bxSlider({
    slideWidth: 266,
    minSlides: 1,
    maxSlides: 5,
	 moveSlides: 1,
    slideMargin: 24
  });
});						   

function PopupSocialMediaShare(pageURL, title, w, h) {
                        var left = (screen.width / 2) - (w / 2);
                        var top = (screen.height / 2) - (h / 2);
        var targetWin = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=yes, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
                   }  

function execute_wwmfun(e){
    var t=jQuery(e).parent().prev().attr("src");
    var n="PM India website";
    var r= jQuery(e).parent().prev().attr("alt");
    var i="pmindia.gov.in";
    if(jQuery.trim(i)=="")
        var s=WWWM_FilterData(jQuery("title").text());
    else 
        var s=i;
    var o=WWWM_FilterData(n);
    var u=jQuery(e).parent().prev("img").attr("src");
    var a= t;
    //document.location.href;
    var f=WWWM_FilterData(r);
    var l="";if(jQuery.trim(u)=="")u=t;
    if(jQuery.trim(n)=="")o=s;
    if(jQuery.trim(r)=="")r=s;
    if(jQuery(e).hasClass("wwm_facebook")){
        wwm_fb_share(s,a,u,f,o)
      }
        if(jQuery(e).hasClass("wwm_twitter"))
            {
               var classNames = jQuery(e).parent().prev().attr('class').split(/\s+/),id; 
                jQuery.each(classNames, function(index, item) {
                // Find class that starts with btn-
                  if(item.indexOf("wp-image-") == 0){                        // Store it
                                                iId = item.replace("wp-image-", "");
                                                tweeterNewsImageShare(iId);
                                                }
                          });              
             }
        if(jQuery(e).hasClass("wwm_gplus"))
        {var l="https://plus.google.com/share?url="+encodeURIComponent(a);wwm_common_share(l)}
        if(jQuery(e).hasClass("wwm_pinit"))
            {var l="http://pinterest.com/pin/create/bookmarklet/?media="+encodeURIComponent(u)+"&url="+encodeURIComponent(a)+"& is_video=false&description="+o;wwm_common_share(l)}
        if(jQuery(e).hasClass("wwm_tumblr"))
        {var l="http://www.tumblr.com/share/photo?source="+encodeURIComponent(u)+"&caption="+o+"&clickthru="+encodeURIComponent(a);wwm_common_share(l)}
    if(jQuery(e).hasClass("wwm_linked"))
        {var l="http://www.linkedin.com/shareArticle?mini=true&url="+encodeURIComponent(a)+"&title="+s+"&source="+encodeURIComponent(a);wwm_common_share(l)}
}
function WWWM_FilterData(e){
    if(jQuery.trim(e)!="")
        return e.replace(/[^\w\sàâäôéèëêïîçùûüÿæœÀÂÄÔÉÈËÊÏÎŸÇÙÛÜÆŒ]/g,"");
         else return""}
      function wwm_fb_share(e,t,n,r,i)
        {
          FB.ui({method:"feed",name:e,link:t,picture:n,caption:r,description:i},function(e){if(e&&e.post_id){}else{}})}
            function wwm_common_share(e){window.open(e,"","menubar=no,toolbar=no,resizable=yes,scrollbars=no,height=400,width=600");return false}jQuery(document).ready(function(e){jQuery(".wwm_socialshare_imagewrapper").hover(function(){if(jQuery(this).find(".wwm_social_share").length==0){
              jQuery(this).find("img").after(jQuery(".wwm_social_share:eq(0)").clone())}jQuery(this).find(".wwm_social_share").show()},function(){jQuery(".wwm_social_share").hide()});var t=!!jQuery.fn.on;if(t){jQuery(".wwm_socialshare_imagewrapper").on("click",".wwm_social_share li",function(e){
                  e.preventDefault();
               })}
        else{
          jQuery(".wwm_socialshare_imagewrapper .wwm_social_share li").live("click",function(e)
            {e.preventDefault();execute_wwmfun(this);}
            )
        }
    })

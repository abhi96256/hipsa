jQuery(function() {
	jQuery.jCryption.defaultOptions = {
			getKeysURL:"?generate=jcryption&esrnd=" + encryptSubmissionsRandomString(),
			submitElement:false,
			submitEvent:"click",
			beforeEncryption:function(){
				 jQuery(".load-enc").remove();	
				 // code for password Check //				 
				 if(document.getElementById('registerform') || document.getElementById('registerform1'))
				 {  if(document.getElementById('registerform')){
                        var email_id="#user_email";
						var submit_id = "#wp-submit";
				        }else
						 {
							var submit_id = "#wp-submit1";
							var email_id="#user_email1"
					  }
				 		// Getting Fields Values//
				 var pass1 = jQuery("#pass1").val();
				 var pass2 = jQuery("#pass2").val();
				 var e_mail = jQuery(email_id).val();
				 var fname = jQuery("#cimy_uef_wp_1").val();
				 var lname = jQuery("#cimy_uef_wp_2").val();
				 var mo_num = jQuery("#cimy_uef_1").val();
				 var captcha_code = jQuery("#captcha_code").val();
				 var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
				 var strength = 0;
				 var pwd_strong = 0;
				 if (pass1.match(/[0-9]/)) {
    			 strength = strength+10;
				 }
				 if (pass1.match(/[a-z]/)) {
    			 strength = strength+26;
				 }
				 if (pass1.match(/[A-Z]/)) {
    			 strength = strength+26;
				 }
				 if (pass1.match(/[^a-zA-Z0-9]/)) {
    			 strength = strength+31;
				 }
				 var g = Math.log( Math.pow( strength, pass1.length ) );
				 var c = (g)/(Math.log( 2 ));
				// alert("c is"+c+"g is"+g);
				if((pass1.match(/([a-z])|([A-Z])/))&&(pass1.match(/([0-9])/))&&(pass1.match(/([!,%,&,@,#,$,^,*,?,_,~])/)))
                                 {
                                        c= c+56;
                                 }
				 if ( c < 56 )
				 { // c should 56 or 40
				 var pwd_strong = 1;	 
				 }
	    		 
				 var re = /^[a-zA-Z\s]+$/;
				 var re_mo = /^[0-9+]+$/;
				 			
				 if(e_mail == "")
				 {
				 alert("Please type your e-mail address."); 
				  jQuery(submit_id).removeAttr('disabled');
				  jQuery(email_id).focus();
				 return false;
				 }// check if e-mail id is blank//
				 else if (!filter.test(e_mail)) {
    			 alert('Please provide a valid email address');
				 jQuery(submit_id).removeAttr('disabled');
				  jQuery(email_id).focus();
				 return false;
				 }// check e-mail format//
				 else if(fname == "")
				 {
				 alert("First name couldn't be empty"); 
				  jQuery(submit_id).removeAttr('disabled');
				 jQuery('#cimy_uef_wp_1').focus();
				 return false;	 
				 }// check first name is not blank //
				 else if(!(re.test(fname)))
    			 {
       			 alert('First name should have only alphabets');
				  jQuery(submit_id).removeAttr('disabled');
				 jQuery('#cimy_uef_wp_1').focus();
				 return false;	
    			 }
				 else if(lname == "")
				 {
				 alert("Last name couldn't be empty"); 
				  jQuery(submit_id).removeAttr('disabled');
				 jQuery('#cimy_uef_wp_2').focus();
				 return false;	 
				 }// Check Lasdt name is not blank
				 else if(!(re.test(lname)))
    			 {
       			 alert('Last name should have only alphabets');
				  jQuery(submit_id).removeAttr('disabled');
				 jQuery('#cimy_uef_wp_2').focus();
				 return false;	
    			 }
				else if(mo_num == "")
				 {
				 alert("Mobile number couldn't be empty"); 
				 jQuery(submit_id).removeAttr('disabled');
				 jQuery('#cimy_uef_1').focus();
				 return false;	 
				 }// check mobile numbet is not blank //
				 else if(mo_num == 0000000000)
				 {
				 alert("Invalid mobile number"); 
				 jQuery(submit_id).removeAttr('disabled');
				 jQuery('#cimy_uef_1').focus();
				 return false;	 
				 }// check mobile numbet is not blank //
				 else if(!(re_mo.test(mo_num)))
    			 {
				 alert("Invalid mobile number"); 
				  jQuery(submit_id).removeAttr('disabled');
				 jQuery('#cimy_uef_1').focus();
				 return false;	
    			 }
				 else if(mo_num.length  < 10)
				 {
				 alert("Mobile number should have Country code also");
				  jQuery(submit_id).removeAttr('disabled');
				 jQuery('#cimy_uef_1').focus();
				 return false;
				 }  
				else if(captcha_code == "")
				 {
				 alert("Captcha code couldn't be empty");	 
				  jQuery(submit_id).removeAttr('disabled');
				 jQuery('#captcha_code').focus();
				 return false;	 
				 } // check Captcha code is not empty
				 else if (/^[a-zA-Z0-9- ]*$/.test(captcha_code) == false) 
				 {
				 alert("Invalid Captcha");	 
				 jQuery(submit_id).removeAttr('disabled');
				 jQuery('#captcha_code').focus();
				 return false;	 
				 }
				 else if(pass1.length < 8)
				 {
				 alert("Please make password length minium 8 character");
				 jQuery(submit_id).removeAttr('disabled');
				 jQuery('#pass1').value = "";
				 jQuery('#pass1').focus();
				 return false;
				 } // check password length is more than 8 charecter //
				 else if(pwd_strong == 1)
				 {
				 alert("Please make password strong. To make it strong, use combination of upper case letters, lower case letters, numbers and symbols like ! @ ? $ % ^ & .");
				  jQuery(submit_id).removeAttr('disabled');
				 jQuery('#pass1').focus();
				 return false;
				 }// check strength that pasword is medium // 0: weak, 1: meduum, 2: strong , 3: very Strong //
				 else if(pass1 != pass2)
				 {
				 alert("Password and confirm passwords should be same");	 
				 jQuery(submit_id).removeAttr('disabled');
				 jQuery('#pass1').value = "";
				 jQuery('#pass1').focus();
				 return false;
				 } // check password should match //
				 
				 //return false; 
				 }
				 
				 // code for password Check  OVER//
				 
				 
				 
				 
				 // code for reset new password //
				  if(document.getElementById('resetpasswordform'))
				 {
				 var pass1 = jQuery("#pass1").val();
				 var pass2 = jQuery("#pass2").val();
				 var pwd_strong = 0;
				 var strength = 0;
					 
 				 if (pass1.match(/[0-9]/)) {
    			 strength = strength+10;
				 }
				 if (pass1.match(/[a-z]/)) {
    			 strength = strength+26;
				 }
				 if (pass1.match(/[A-Z]/)) {
    			 strength = strength+26;
				 }
				 if (pass1.match(/[^a-zA-Z0-9]/)) {
    			 strength = strength+31;
				 }
				 var g = Math.log( Math.pow( strength, pass1.length ) );
				 var c = (g)/(Math.log( 2 ));
				// alert("c is"+c+"g is"+g);
				if((pass1.match(/([a-z])|([A-Z])/))&&(pass1.match(/([0-9])/))&&(pass1.match(/([!,%,&,@,#,$,^,*,?,_,~])/)))
                                 {
                                        c= c+56;
                                 }
				if ( c < 56 )
				 { // c should 56 or 40
				 var pwd_strong = 1;	 
				 }
				
				 if(pass1.length < 8)
				 {
				 alert("Please make password length minium 8 character");
				 jQuery("#wp-submit").removeAttr('disabled');
				 jQuery('#pass1').value = "";
				 jQuery('#pass1').focus();
				 return false;
				 } // check password length is more than 8 charecter //
				 else if(pwd_strong == 1)
				 {
				 alert("Please make password strong, to make it stronger, use upper and lower case letters, numbers and symbols like ! @ ? $ % ^ & .");
				  jQuery("#wp-submit").removeAttr('disabled');
				 jQuery('#pass1').focus();
				 return false;
				 }// check strength that pasword is medium // 0: weak, 1: meduum, 2: strong , 3: very Strong //
				 else if(pass1 != pass2)
				 {
				 alert("Password and confirm passwords should be same");
				  jQuery("#wp-submit").removeAttr('disabled');
				 jQuery('#pass1').value = "";
				 jQuery('#pass1').focus();
				 return false;
				 } // check password should match //	 
				 }
				 
				 // code for reset new password OVER//
				 
				 
				 jQuery('form').append('<div class="load-enc"><div class="enc-loading"><img src="../../wp-content/plugins/wp-form-encryption/js/processing.gif" ></div></div>');
                          return true;},
			postVariable:"jCryption",
			formFieldSelector:":input"
                        
		};
            
	if(typeof forms != 'undefined')
	{
		for(var i in forms) {
			if(typeof jQuery("#" + forms[i]).attr('id') != 'undefined') {
				jQuery("#" + forms[i]).jCryption();
			}
		}
	}
	
	 jQuery( ".update-profile-fro" ).click(function() {
		  jQuery(".load-enc").remove();					   
          jQuery('.submit').prepend('<div class="load-enc"><div class="enc-loading"><img src="../../wp-content/plugins/wp-form-encryption/js/processing.gif" ></div></div>');
                          return true;
                   });
   
});

function encryptSubmissionsRandomString() {
	var chars = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXTZabcdefghiklmnopqrstuvwxyz";
	var length = 20;
	var randomstring = '';
	for (var i = 0; i < length; i++) {
		var rnum = Math.floor(Math.random() * chars.length);
		randomstring += chars.substring(rnum,rnum+1);
	}
	return randomstring;
}
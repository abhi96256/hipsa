<?php include("header.php"); ?>
<style>
.contact_us {
	max-width: 800px;
	margin: 0 auto;
	padding: 50px;
	background-color: #f2f2f2;
	border-radius: 10px;
	box-shadow: 0px 0px 10px #888888;
}


/*h1 {*/
/*	text-align: center;*/
/*	margin-bottom: 50px;*/
/*}*/

form {
	display: grid;
	grid-template-columns: repeat(2, 1fr);
	grid-gap: 20px;
}

label {
	display: block;
	font-weight: bold;
	margin-bottom: 10px;
}

input[type="text"], input[type="email"], textarea {
	width: 100%;
	padding: 12px;
	border: 1px solid #ccc;
	border-radius: 4px;
	resize: none;
}

input[type="submit"] {
	background-color: #4CAF50;
	color: white;
	padding: 12px 20px;
	border: none;
	border-radius: 4px;
	cursor: pointer;
}

input[type="submit"]:hover {
	background-color: #3e8e41;
}

/*.contact-info {*/
/*	margin-top: 50px;*/
/*	text-align: center;*/
/*}*/

/*.contact-info h2 {*/
/*	margin-bottom: 20px;*/
/*}*/

/*.contact-info p {*/
/*	margin-bottom: 10px;*/
/*}*/
/*.context span{*/
/*    letter-spacing: 3px;*/
/*    text-transform: uppercase;*/
/*}*/

.context h3{
    text-transform: none;
    font-size: 26px;
    margin: 0 auto 15px;
    letter-spacing: 1px;
    padding-bottom: 16px;
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
    line-height: 1.1;
    color: #303233;
}

.contact_wrapper p{
    font-family: arial, helvetica, sans-serif;
    
}
.contact_form{
    margin-top:50px;
}    
</style>
<link href="wp-content/themes/pmindia2015/css/owl.carousel.css" rel="stylesheet">
<link href="wp-content/themes/pmindia2015/css/owl.theme.css" rel="stylesheet">
<script type="text/javascript" src="wp-content/themes/pmindia2015/js/owl.carousel.js"></script>
<section class="wrapper inner-banner-wrapper banner-know-pm">            
			<div class="sub-banner" style="background:url(assets/images/banner-2.jpeg) no-repeat;"></div><div id="skip_to_main"></div>	
</section>
<section class="contact_us">
    <div class="row">
        <div class="col-md-6 context">
            <span>GET CONNECTED</span>
            <h3>I’d love to hear from you</h3><br>
            <div class="contact_wrapper">
            <p>If you have any questions, suggestions or comments, please get in touch. For all media requests or speaking engagement, please email:</p><br>
            <span>Konnexions Broadcast Private Limited,<br>
            Plot No 87, Level 3, Sector – 44,<br>
            Gurgaon –122002 Haryana</span>
                
            </div>
        </div>
        <div class="col-md-6 contact_form">
            <!--<h1>Contact Us</h1>-->
        <div id="msg2"></div>
		<form id="contact-form" action="#" method="POST" >
			<label for="name">Name:</label>
			<input type="text" id="name" name="name" placeholder="Your name..">

			<label for="email">Email:</label>
			<input type="email" id="email" name="email" placeholder="Your email..">

			<label for="message">Message:</label>
			<textarea id="message" name="message" placeholder="Write something.."></textarea>

			<input type="submit" class="contact-btn" value="Submit">
		</form>
        </div>
    </div>
</section>
	<!--<div class="container contact_us">-->
	<!--	<h1>Contact Us</h1>-->
	<!--	<form>-->
	<!--		<label for="name">Name:</label>-->
	<!--		<input type="text" id="name" name="name" placeholder="Your name..">-->

	<!--		<label for="email">Email:</label>-->
	<!--		<input type="email" id="email" name="email" placeholder="Your email..">-->

	<!--		<label for="message">Message:</label>-->
	<!--		<textarea id="message" name="message" placeholder="Write something.."></textarea>-->

	<!--		<input type="submit" value="Submit">-->
	<!--	</form>-->
	<!--	<div class="contact-info">-->
	<!--		<h2>Get in touch</h2>-->
	<!--		<p>Feel free to contact us if you have any questions or concerns.</p>-->
	<!--		<p><strong>Email:</strong> info@yourcompany.com</p>-->
	<!--		<p><strong>Phone:</strong> (123) 456-7890</p>-->
	<!--		<p><strong>Address:</strong> 123 Main Street, Anytown USA</p>-->
	<!--	</div>-->
	<!--</div>-->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
    $(document).ready(function () {
        $(".contact-btn").click(function () {
            var formdata = $("#contact-form").serialize();
            formdata += "&action=lead";
            $.ajax({
                type: "post",
                url: "insert.php",
                data: formdata,
                contentType: "application/x-www-form-urlencoded",
                beforeSend: function () {
                    // $(".submit-btn-request").html("saving...");
                    $(".contact-btn").prop("disabled", true);
                },
                success: function (responseData, textStatus, jqXHR) {
                    // $(".submit-btn-request").html("Request a Call Back");
                    $(".contact-btn").prop("disabled", false);
                    var obj = $.parseJSON(responseData);
                    if (obj.response == "error") {
                        $("#msg2").html("<span class='alert alert-danger'>" + obj.message + "</span>");
                    }
                    if (obj.response == "success") {
                        $("#msg2").html("<span class='alert alert-success'>" + obj.message + "</span>");
                        setTimeout(function () {
                            window.location.href = "https://www.kanthidsuresh.com/";
                        }, 1000);
                    }
                },
            });
        });
    });
</script>
<?php include("footer.php"); ?>
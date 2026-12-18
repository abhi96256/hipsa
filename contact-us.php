<?php include("head.php"); ?>
<?php include("header.php"); ?>

  <link rel="stylesheet" href="assets/css/style-1.css">
<div class="page-wrapper">
    <!--Page Title-->
    <section class="page-title" style="background-image:url(images/background/6.jpg);">
        <div class="auto-container">
            <h1>Get in Touch With Us</h1>
        </div>
    </section>
    <!--End Page Title-->
    
    <!--Contact Section-->
    <section class="contact-section">
    	<div class="auto-container">
        
        	<!--Contact Info Tabs-->
            <div class="contact-info-tabs">
                <!--Product Tabs-->
                <div class="contact-tabs c-tabs-box">
                    <!--Tabs Container-->
                    <div class="tabs-content">
                        <!--Tab / Active Tab-->
                        <div class="tab active-tab" id="contact-tab-one">
        					<div class="row clearfix">
                                <!--Accordian Column-->
                                <div class="accordian-column col-md-4 col-sm-12 col-xs-12">
                                    <div class="column-inner">
                                        <!--Accordion Box-->
                                        <ul class="accordion-box style-four">
                                            
                                            <!--Block-->
                                            <li class="accordion block active-block">
                                                <div class="acc-btn active"><div class="icon-outer"><span class="icon icon-plus fa fa-angle-right"></span> </div>Corporate Office</div>
                                                <div class="acc-content current">
                                                    <div class="content">
                                                        <ul class="info-list">
                                                            <li><span class="icon flaticon-placeholder-3"></span><strong>Address:</strong> Plot No. 87, Sec 44 Gurugram Haryana. (122003)</li>
                                                            <li><span class="icon flaticon-telephone"></span><strong>Call Us:</strong><br> (0124) 4080343 <br>(0124) 4080156</li>
                                                            <li><span class="icon flaticon-e-mail-envelope"></span><strong>Mail Us:</strong><br> info@hipsa.co.in</li>
                                                            <li><span class="icon fa fa-clock-o"></span><strong>Opening Time:</strong><br> Mon - Sat: 09.00am to 18.00pm</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                            
                                        </ul>
                                    </div>
                                </div>
                                <!--Form Column-->
                                <div class="form-column col-md-8 col-sm-12 col-xs-12">
                                    <!-- Contact Form -->
                                    <div class="contact-form ">
                                        <h2>Send us a Message</h2>
                                        <!--Comment Form-->
                                        <div class="msg2"></div>
                                        <form action="" id="enq_form" class="contact-page-form-1">
                                            <div class="row clearfix">
                                                <div class="col-md-6 col-sm-6 col-xs-12 form-group">
                                                    <input type="text" name="u_name" placeholder="Your Name*" required>
                                                </div>
                
                                                <div class="col-md-6 col-sm-6 col-xs-12 form-group">
                                                    <input type="email" name="u_email" placeholder="Email Address*" required>
                                                </div>
                                                
                                                <div class="col-md-6 col-sm-6 col-xs-12 form-group">
                                                    <input type="text" name="u_phone" placeholder="Phone Num" required>
                                                </div>
                                                
                                                <div class="col-md-6 col-sm-6 col-xs-12 form-group">
                                                    <input type="text" name="u_subject" placeholder="Subject" required>
                                                </div>
                
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group">
                                                    <textarea name="u_msg" placeholder="Your Message..."></textarea>
                                                </div>
                
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group">
                                                    <button class="theme-btn btn-style-one submit-btn-request" type="button" name="Submit" value="Submit">Submit</button>
                                                </div>
                
                                            </div>
                                        </form>
                
                                    </div>
                                    <!--End Comment Form -->
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        
        	
        </div>
    </section>
    <!--End Contact Section-->
</div>
<?php include("foot.php"); ?>
<?php include("footer.php"); ?>
<script>
    $(document).ready(function () {
        $(".submit-btn-request").click(function () {
            var formdata = $("#enq_form").serialize();
            formdata += "&action=lead";
            $.ajax({
                type: "post",
                url: "insert.php",
                data: formdata,
                contentType: "application/x-www-form-urlencoded",
                beforeSend: function () {
                    // $(".submit-btn-request").html("saving...");
                    $(".submit-btn-request").prop("disabled", true);
                },
                success: function (responseData, textStatus, jqXHR) {
                    // $(".submit-btn-request").html("Request a Call Back");
                    $(".submit-btn-request").prop("disabled", false);
                    var obj = $.parseJSON(responseData);
                    if (obj.response == "error") {
                        $("#msg2").html("<span class='alert alert-danger'>" + obj.message + "</span>");
                    }
                    if (obj.response == "success") {
                        $("#msg2").html("<span class='alert alert-success'>" + obj.message + "</span>");
                        setTimeout(function () {
                            window.location.href = "https://hipsa.co.in/";
                        }, 1000);
                    }
                },
            });
        });
    });
</script>    
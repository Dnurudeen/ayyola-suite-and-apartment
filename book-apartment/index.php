<?php
    // ini_set("include_path", '/home/mmxgftdd/php:' . ini_get("include_path") );
    
        use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;
    
    //Load Composer's autoloader
    require 'vendor/autoload.php';
    
    if(isset($_POST['submit'])){
    //Import PHPMailer classes into the global namespace
    //These must be at the top of your script, not inside a function
    
    
    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);
    
    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);
    
            //   $to = "info@ayoolasuite.com";
          $name = $_POST['name'];
          $userid = $_POST['userid'];
          $userid2 = $_POST['userid2'];
          $gender = $_POST['gender'];
          $residential = $_POST['residential'];
          $occupation = $_POST['occupation'];
          $phone = $_POST['phone'];
          $email = $_POST['email'];
          $guest_number = $_POST['guest-number'];
          $ename = $_POST['ename'];
          $ephone = $_POST['ephone'];
          $purpose = $_POST['purpose'];
          $purpose2 = $_POST['purpose2'];
          $duration = $_POST['duration'];
          $checkin = $_POST['checkin'];
    
    try {
        //Server settings
        $mail->SMTPDebug = false;                      //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'mail.ayoolasuite.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'info@ayoolasuite.com';                     //SMTP username
        $mail->Password   = 'Newemailpass@';                               //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
    
        //Recipients
        $mail->setFrom('info@ayoolasuite.com', "Ayoola's Suite and Apartments");
        $mail->addAddress('info@ayoolasuite.com', "Ayoola's Suite and Apartments");     //Add a recipient
        $mail->addAddress('theayoolasuites@gmail.com', 'Mr Ayoola');              //Name is optional
        $mail->addAddress($email, $name);
        $mail->addReplyTo('theayoolasuites@gmail.com', 'Mr Ayoola');
        // $mail->addCC('cc@example.com');
        // $mail->addBCC('bcc@example.com');
    
        //Attachments
        // $mail->addAttachment('images/flyer.jpeg', 'new.jpg');         //Add attachments
        // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name
    
        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = "Alert! from Ayoola's Suite and Apartments.";
        $mail->Body    = "Name: $name <br>" . "Valid ID: $userid <br>" . "Other Valid ID: $userid2 <br>" . "Gender: $gender <br>" . "Residential Address: $residential <br>" . "Occupation: $occupation <br>" . "Phone: $phone <br>" . "Email: $email <br>" . "Number of Guest: $guest_number <br>" . "Emergency Name: $ename <br>" . "Emergency Phone No.: $ephone <br>" . "Purpose: $purpose <br>" . "Other purpose: $purpose2 <br>" . "Duration: $duration <br>" . "Check-in Date: $checkin <br><br><br><br>";
        // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
    
        $mail->send();
            echo "<div style='background-color: green; padding: 30px; color: white; text-align: center; margin-top: 35px; font-size: 20px;'>Congratulations! Your booking is being processed</div>"; 
            // echo "<script>alert('Booking has been sent successfully')</script>";
    } catch (Exception $e) {
        echo "<div style='background-color: red; padding: 30px; color: white; text-align: center; margin-top: 35px; font-size: 20px;'>Booking not successfully sent</div>";    
        
    }
    
    }
    
    
    //  if(isset($_POST["submit"])){
    //       $to = "info@ayoolasuite.com";
    //       $name = $_POST['name'];
    //       $userid = $_POST['userid'];
    //       $gender = $_POST['gender'];
    //       $residential = $_POST['residential'];
    //       $occupation = $_POST['occupation'];
    //       $phone = $_POST['phone'];
    //       $email = $_POST['email'];
    //       $guest_number = $_POST['guest-number'];
    //       $ename = $_POST['ename'];
    //       $ephone = $_POST['ephone'];
    //       $purpose = $_POST['purpose'];
    //       $duration = $_POST['duration'];
    //       $checkin = $_POST['checkin'];

    //       $subject = "New form submission from $name";
    //       $subject2 = "Ayoola's Suite & Apartments";

    //       $message = "Name: $name \n" . "Valid ID: $userid \n" . "Gender: $gender \n" . "Residential Address: $residential \n" . "Occupation: $occupation \n" . "Phone: $phone \n" . "Email: $email \n" . "Number of Guest: $guest_number \n" . "Emergency Name: $ename \n" . "Emergency Phone No.: $ephone \n" . "Purpose: $purpose \n" . "Duration: $duration \n" . "Check-in Date: $checkin \n\n\n\n";
    //       $message2 = "We have received your informations, We'll get back to you as soon as possible.";

    //       $headers = "From: $name";
    //       $headers2 = "From: Ayoola's Suite & Apartments";

    //       $response = mail($to,$subject,$message,$headers);
    //       $feedback = mail($email,$subject2,$message2,$headers2);

    //       if($response && $feedback == true){
    //           header('Location: thankyou.php');
    //       }else{
    //           echo "<div style='background-color: red; padding: 30px; color: white; text-align: center; margin-top: 75px;'>Booking not Successful!</div>";

    //       }
    //  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Apartment</title>

    <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=Edge">
     <meta name="description" content="Kindly fill out the form to book an apartment">
     <meta name="keywords" content="Book Apartment">
     <meta name="author" content="Nurudeen Daniju">
     <meta property="og:image" content="thanks.gif">
     <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

     <link rel="stylesheet" href="../css/bootstrap.min.css">
     <link rel="stylesheet" href="../css/font-awesome.min.css">
     <link rel="stylesheet" href="../css/owl.carousel.css">
     <link rel="stylesheet" href="../css/owl.theme.default.min.css">
          <link rel="shortcut icon" href="../images/logo-ayoola.png" type="image/x-icon">


     <!-- MAIN CSS -->
     <link rel="stylesheet" href="../css/style.css">

              <!-- WhatsApp API -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    
    
    
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-MT3MHXJHYZ">
</script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-MT3MHXJHYZ');
</script>
</head>
<body>
        <!-- WHATSAPP ICON -->
        <style>
     .float{
         position:fixed;
         width:60px;
         height:60px;
         bottom:40px;
         right:40px;
         background-color:#25d366;
         color:#FFF;
         border-radius:50px;
         text-align:center;
         font-size:30px;
         box-shadow: 2px 2px 3px #999;
         z-index:100;
     }
 
     .my-float{
         margin-top:16px;
     }
 </style>
 <a href="https://api.whatsapp.com/send?phone=2347038473051&text=" class="float" target="_blank">
 <i class="fa fa-whatsapp my-float"></i>
 </a>
 <!-- WHATSAPP ICON -->


     <!-- PRE LOADER -->
     <section class="preloader">
          <div class="spinner">

               <span class="spinner-rotate"></span>
               
          </div>
     </section>


     <!-- MENU -->
     <section class="navbar custom-navbar navbar-fixed-top" role="navigation">
        <div class="container">
             <div class="navbar-header">
                  <button class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                       <span class="icon icon-bar"></span>
                       <span class="icon icon-bar"></span>
                       <span class="icon icon-bar"></span>
                  </button>

                  <!-- lOGO TEXT HERE -->
                  <a href="/" class="navbar-brand" style="font-size: 25px;"><b><span class="text-danger">Ayoola's</span> Suite</b></a>
             </div>

             <!-- MENU LINKS -->
             <div class="collapse navbar-collapse">
                  <ul class="nav navbar-nav navbar-nav-first">
                       <li class="active"><a href="../">Home</a></li>
                       <li><a href="../apartments/">Apartments</a></li>
                       <!-- <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Other <span class="caret"></span></a>
                            
                            <ul class="dropdown-menu">
                                 <li><a href="blog-posts.html">Blog</a></li>
                                 <li><a href="team.html">Team</a></li>
                                 <li><a href="testimonials.html">Testimonials</a></li>
                                 <li><a href="terms.html">Terms</a></li>
                            </ul>
                       </li> -->
                       <li><a href="../#aboutus">About Us</a></li>
                       <li><a href="../contact/">Contact Us</a></li>
                  </ul>
             </div>

        </div>
   </section>
<br><br>
   <div>

</div>

<style>
     @media only screen and (min-width: 950px) {
          #booking{
               padding-left: 20rem;
               padding-right: 20rem;
          }
     }

</style>

    <section id="">
          <div>
               <div class="container">
               <form action="" method="post" style="background-color: #f0f0f0; padding: 30px 0px; border-radius: 20px;">
                    <div class="container">
                         <div class="text-center">
                              <h1>Book Apartment</h1>
               
                              <p class="lead">Kindly fill out the below to book an apartment</p>
                         </div>
                    </div>
                    <br><br>
                    <div class="container">
                         <div class="row">
                              <div id="booking">
                              <div class="form-group col-md-12">
                                   <label for="Fullname">Fullname:</label>
                                   <input type="text" name="name" required class="form-control" placeholder="type your name in full">
                              </div>
                              
                              <div class="form-group col-md-12" style="margin-top: 2rem; margin-bottom: 2rem;">
                                   <label for="Identification">Identification</label> <br>
                                   <small><b>Note: Original ID is required for check in</b></small><br>
                                   <select name="userid" required onchange="showDiv()" class="form-control" id="id">
                                        <option value="">Select ID</option>
                                        <option value="Passport">Passport</option>
                                        <option value="Driver License">Driver License</option>
                                        <option value="other">Other</option>
                                   </select>
                                   <br>
                                   <div id="hidden_div_pbt" style="display: none; margin-bottom: 3rem;">
                                        <input type="text" name="userid2" placeholder="Input valid ID" class="form-control">
                                   </div>
                              </div>
                              <div class="form-group col-md-12">
                                   <label for="Gender">Gender</label>
                                   <select name="gender" required class="form-control" id="">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                   </select>
                              </div>
                              <div class="form-group col-md-12">
                                   <label for="Residential Address">Residential Address</label>
                                   <input type="text" name="residential" required class="form-control">
                              </div>
                              <div class="form-group col-md-12">
                                   <label for="Occupation">Occupation</label>
                                   <input type="text" name="occupation" required class="form-control">
                              </div>
                              <div class="form-group col-md-12">
                                   <label for="Phone No.">Phone No.</label>
                                   <input type="tel" name="phone" required class="form-control">
                              </div>
                              <div class="form-group col-md-12">
                                   <label for="Email">Email</label>
                                   <input type="email" name="email" required class="form-control">
                              </div>
                              <div class="form-group col-md-12">
                                   <label for="Number of guest">Number of guest</label>
                                   <input type="number" name="guest-number" class="form-control">
                              </div>
                              
                              <div class="col-md-12" style="margin-top: 5rem; margin-bottom: 5rem; background-color: #eee; padding: 20px;">
                                   <fieldset>
                                        <legend><i>Emergency Informations</i></legend>
                                        <div class="form-group col-md-12">
                                             <label for="Fullname">Fullname</label>
                                             <input type="text" class="form-control" name="ename" required placeholder="type name in full">
                                        </div>
                                        <div class="form-group col-md-12">
                                             <label for="Phone No.">Phone No.</label>
                                             <input type="tel" name="ephone" required class="form-control" placeholder="">
                                        </div>
                                   </fieldset>
                              </div>
                              <div class="form-group col-md-12">
                                   <label for="Purpose">Purpose</label>
                                   <select name="purpose" onchange="showDiv()" required class="form-control" id="purpose">
                                        <option value="">Select Purpose</option>
                                        <option value="Vacation">Vacation</option>
                                        <option value="Party">Party</option>
                                        <option value="Bridal Shower">Bridal Shower</option>
                                        <option value="Photoshoot">Photoshoot</option>
                                        <option value="others">Other</option>
                                   </select>
                                   <br>
                                   <div id="hidden_div_pod" style="display: none; margin-bottom: 3rem;">
                                        <input type="text" class="form-control" name="purpose2" placeholder="Input your purpose">
                                   </div>
                              </div>
                              <div class="form-group col-md-12">
                                   <label for="Duration of stay">Duration of stay</label>
                                   <input type="number" name="duration" required class="form-control">
                              </div>
                              <div class="form-group col-md-12">
                                   <label for="Check-In Date">Check-In Date</label>
                                   <input type="date" name="checkin" required class="form-control">
                              </div>
                              <div class="col-md-12">
                                   <button name="submit" class="btn btn-danger">Submit</button>
                                   <!-- <input type="button" name="submit" class="btn btn-danger" value="Submit"> -->
                              </div>
                         </div>
                    </div>
               </form>
               </div>
          </div>
    </section>

<script>
     function showDiv(select){
			getSelectValue = document.getElementById("purpose").value;
               getSelectValueID = document.getElementById("id").value;

				if (getSelectValue == "others") {
					document.getElementById('hidden_div_pod').style.display = "block";
				}
				else {
					document.getElementById('hidden_div_pod').style.display = "none";
				}


				if(getSelectValueID == "other") {
					document.getElementById('hidden_div_pbt').style.display = "block";
				}
				else {
					document.getElementById('hidden_div_pbt').style.display = "none";
				}

		}
</script>


      <!-- FOOTER -->
      <footer id="footer">
        <div class="container">
             <div class="row">

                  <div class="col-md-4 col-sm-6">
                       <div class="footer-info">
                            <div class="section-title">
                                 <h2>Address</h2>
                            </div>
                            <address>
                                 <p>Engineer Shina Adedeji Cresent, Road 1A - Along Aunty Bose Nur & Pry School GRA <br>Sabo Sagamu, Ogun State</p>
                            </address>

                            <ul class="social-icon">
                                 <li><a href="https://web.facebook.com/profile.php?id=61555025254225" class="fa fa-facebook-square" attr="facebook icon"></a></li>
                                 <li><a href="#" class="fa fa-twitter"></a></li>
                                 <li><a href="#" class="fa fa-instagram"></a></li>
                            </ul>

                            <div class="copyright-text"> 
                                 <p>Copyright &copy; 2024 Ayoola's Suite</p>
                                 <p>Designed by: <a href="https://dnurudeen.github.io/" target="_blank">Deen's Code</a></p>
                            </div>
                       </div>
                  </div>

                  <div class="col-md-4 col-sm-6">
                       <div class="footer-info">
                            <div class="section-title">
                                 <h2>Contact Info</h2>
                            </div>
                            <address>
                                 <p><i class="fa fa-phone"></i> (+234) 703 847 3051 | (+234) 816 377 7510</p>
                                 <p><i class="fa fa-whatsapp"></i> (+234) 703 847 3051</p> <br>
                                 <p><i class="fa fa-envelope"></i><a href="mailto:contact@company.com"> theayoolasuites@gmail.com</a></p>
                            </address>

                            <div class="footer_menu">
                                 <h2>Quick Links</h2>
                                 <ul>
                                      <li><a href="../">Home</a></li>
                                      <li><a href="../#aboutus">About Us</a></li>
                                      <!-- <li><a href="terms.html">Terms & Conditions</a></li> -->
                                      <li><a href="../contact/">Contact Us</a></li>
                                 </ul>
                            </div>
                       </div>
                  </div>

                  <div class="col-md-4 col-sm-12">
                       <div class="footer-info newsletter-form">
                            <div class="section-title">
                                 <h2>Newsletter Signup</h2>
                            </div>
                            <div>
                                 <div class="form-group">
                                      <form action="#" method="get">
                                           <input type="email" class="form-control" placeholder="Enter your email" name="email" id="email" required>
                                           <input type="submit" class="form-control" name="submit" id="form-submit" value="Send me">
                                      </form>
                                      <span><sup>*</sup> Please note - we do not spam your email.</span>
                                 </div>
                            </div>
                       </div>
                  </div>
             </div>
        </div>
   </footer>

     <!-- SCRIPTS -->
     <script src="../js/jquery.js"></script>
     <script src="../js/bootstrap.min.js"></script>
     <script src="../js/owl.carousel.min.js"></script>
     <script src="../js/smoothscroll.js"></script>
     <script src="../js/custom.js"></script>
</body>
</html>
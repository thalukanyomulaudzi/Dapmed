<?php

  $_POST  = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
  $receiving_email_address = $_POST['email'];
 
  $errors = '';
  $myemail = 'info@dapmedconsultants.co.za';//<-----Put Your email address here.
  if(empty($_POST['name'])  || 
    empty($_POST['email']) || 
    empty($_POST['message']))
  {
      $errors .= "\n Error: all fields are required";
  }

  $name = $_POST['name']; 
  $email_address = $_POST['email']; 
  $message = $_POST['message']; 

  if (!preg_match(
  "/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/i", 
  $email_address))
  {
      $errors .= "\n Error: Invalid email address";
  }

  if( empty($errors))
  {
    $to = $myemail; 
    $email_subject = "Contact form submission: $name";
    $email_body = "You have received a new message. ".
    " Here are the details:\n \nName: $name \nEmail: $email_address \nMessage:\n$message"; 
    
    $headers = "From: $myemail\n"; 
    $headers .= "Reply-To: $email_address";
    
    $send_msg = "Dear ".$name."\n\n\nWe have received your query and will be in contact soon!\n\n\nKind Regards,\nDapmed Consultants";
    mail($to,$email_subject,$email_body,$headers);

    mail($email_address, "We have received your query", $send_msg, "FROM: $myemail\n");
    //redirect to the 'thank you' page
    header('Location: contact-form-thank-you.html');
  } 
 
?>

<?php
  echo nl2br($errors);
?>
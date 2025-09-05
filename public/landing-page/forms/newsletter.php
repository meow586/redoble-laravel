<?php
  /**
  * Requires the "PHP Email Form" library
  * The "PHP Email Form" library is available only in the pro version of the template
  * The library should be uploaded to: vendor/php-email-form/php-email-form.php
  * For more info and help: https://bootstrapmade.com/php-email-form/
  */

  // Replace contact@example.com with your real receiving email address
 <?php
  // Set your real receiving email address here
  $receiving_email_address = 'lalunacocina@gmail.com';

  // Load the PHP Email Form library
  if ( file_exists($php_email_form = '../assets/vendor/php-email-form/php-email-form.php') ) {
    include( $php_email_form );
  } else {
    die( 'Unable to load the "PHP Email Form" Library!');
  }

  $contact = new PHP_Email_Form;
  $contact->ajax = true;

  // Where to send the subscription
  $contact->to = $receiving_email_address;

  // Who the message is from
  $contact->from_name = 'La Luna Cocina Website';
  $contact->from_email = $_POST['email'];
  $contact->subject = "New Newsletter Subscription";

  // If you want to use SMTP, fill in your details here and uncomment:
  /*
  $contact->smtp = array(
    'host' => 'smtp.yourhost.com',
    'username' => 'your_smtp_username',
    'password' => 'your_smtp_password',
    'port' => '587'
  );
  */

  // The message
  $contact->add_message( $_POST['email'], 'Subscriber Email');

  echo $contact->send();
?>


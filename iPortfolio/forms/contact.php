<?php
  /**
  * Requires the "PHP Email Form" library
  * The "PHP Email Form" library is available only in the pro version of the template
  * The library should be uploaded to: vendor/php-email-form/php-email-form.php
  * For more info and help: https://bootstrapmade.com/php-email-form/
  */

  // Replace contact@example.com with your real receiving email address
  
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  
  // Vérifier si la méthode de requête est POST
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      // Récupérer et nettoyer les données du formulaire
      $name = htmlspecialchars(trim($_POST["name"]));
      $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
      $subject = htmlspecialchars(trim($_POST["subject"]));
      $message = htmlspecialchars(trim($_POST["message"]));
  
      // Valider les données du formulaire
      if (empty($name) || empty($email) || empty($subject) || empty($message)) {
          http_response_code(400);
          echo "Veuillez remplir tous les champs du formulaire.";
          exit;
      }
  
      // Adresse email de réception
      $to = 'wassilatongui10@gmail.com';
  
      // En-têtes de l'email
      $headers = "From: $email\r\nReply-To: $email\r\n";
  
      // Envoyer l'email
      if (mail($to, $subject, $message, $headers)) {
          http_response_code(200);
          echo "OK";
      } else {
          http_response_code(500);
          echo "Une erreur est survenue. Veuillez réessayer plus tard.";
      }
  } else {
      http_response_code(403);
      echo "Une erreur est survenue. Veuillez réessayer plus tard.";
  }
  ?>
  
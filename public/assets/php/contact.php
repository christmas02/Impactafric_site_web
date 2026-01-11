
    <?php
    if (isset($_POST['submit'])) {

     $to      = 'info@impactafric.com'; // le meil de destination df
     
     $nom    = 'De : ' . $_POST['name'];
     $telephone   = $_POST['phone'];
     $email  = 'email : ' . $_POST['email'];
     $messages = 'Message : ' . $_POST['message'];
      
     $subject = 'FORMULAIRE DE CONTACT';
     $message = $nom . "\r\n" . $telephone . "\r\n" . $email . "\r\n" . $messages;
     
     $headers = 'From:' . $nom . "\r\n" . 
     'Reply-To: talouama@gmail.com' . "\r\n" . //le mail de l'espediteur
     'X-Mailer: PHP/' . phpversion();
    
    if(mail($to,$headers,$message))
        {
            echo "Super !!! mail envoye";
        }
    else
        {
            echo "Une erreur c'est produite lors de l'envois de l'email.";
        }
    header('location:http://impactafric.com');
        
    }
     

 ?>

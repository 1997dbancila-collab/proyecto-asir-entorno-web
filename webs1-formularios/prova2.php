<?php
// PHP mailer utilitzarm el vendor per a poder manar mails als professors
include "conex.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
require 'vendor/autoload.php';

// Funcio per  gener una sring amb 6 caracters randoms que sera el codi que rebra el professor
function generateRandomString($length = 6) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correuProfessor = $_POST['correuProfessor'];
    // Aquest if per validar que el format del correu es valid sino que salti un missatge d'error
    if (!filter_var($correuProfessor, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Error: El format del correu no es valid";
        include 'Formulari2.php';
        exit();
    }
    $nom = $_POST['nom'];
    $primerCognom = $_POST['primerCognom'];
    $segonCognom = $_POST['segonCognom'];
    $numeroTelefon = $_POST['numeroTelefon'];

    //Fem aquest select per veure si hi existeixen persones amb el correu o numero introduit al formulari
    $query = "SELECT * FROM profesores WHERE correuProfessor = '$correuProfessor' OR numeroTelefon = '$numeroTelefon'";
    $result = mysqli_query($conn, $query);
    // Que ens salti error si troba a algui que hi sigui al formulari
    if (mysqli_num_rows($result) > 0) {
        $error_message = "Error: El correu o el numero de telefon ja estan registrats";
        include 'Formulari2.php'; 
        exit();
    }

    $codigo = generateRandomString(6);

    $sql = "INSERT INTO profesores (correuProfessor, nom, primerCognom, segonCognom, numeroTelefon, codigo) 
            VALUES ('$correuProfessor', '$nom', '$primerCognom', '$segonCognom', '$numeroTelefon', '$codigo')";
    if (mysqli_query($conn, $sql)) {
        // Amb el php mailer fem un send del mail al professor amb les cosses que necesitem hauriem d'utilitzar un correu existent per fer això i jo he agafat el meu i ho he fet amb les claus de 2nd step Auth per a que sigui segur per a mi ja que no sabran la meva contrasenya
        $mail = new PHPMailer(true);
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = getenv('SMTP_USER');
        $mail->Password = getenv('SMTP_PASS');
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        //Format del correu
        $mail->setFrom(getenv('SMTP_USER'));
        $mail->addAddress($correuProfessor);
        $mail->Subject = 'Codi de registre';
        $mail->Body = 'El seu codi de registre es: ' . $codigo . "\n\n" .
                      'Completi el registre en el seguent form: 192.168.21.37/Formulari3.php';
        // si el correu ha sigut enviat amb exit et retornar al inici de sessió
        if ($mail->send()) {
            header("Location: Formulari1.php");
            exit();
        } else {
            echo 'El correo electrónico no pudo ser enviado.';
        }
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

?>

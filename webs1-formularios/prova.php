<?php
include "conex.php";
$error = ""; // Variable per l'error

if (isset($_POST['user']) && isset($_POST['pass'])){
    function validate($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    // Variables que agafen el usuari i la contrasenya des la base de dades
    $user = validate($_POST['user']);
    $pass = validate($_POST['pass']);

    // Amb aquesta variable pasem a sha256 la contrasenya introduida per poder accedir ja que les contrasenyes del conserge i l'admin estan codificades per a que sigui més segur
    $pass_hash = hash('sha256', $pass);
    //Select de la base de dades per tenir el usuari que hem introduit per a que despres verifiqui que existeix
    $sql = "SELECT * FROM administració WHERE nom='$user'";
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        // Verificar si la contrasenya hash coinsideix amb la contrasenya que hi es a la base de dades
        if($pass_hash === $row['contrasenya']) {
            // Amb això fem que si inicia la sessió amb admin ens manin a dades o si es amb conserge al Formulari 2
            if ($row['nom'] == 'admin') {
                header("Location: dades.php");
            } elseif ($row['nom'] == 'conserge') {
                header("Location: Formulari2.php");
            } else {
                // Si l'usuari no es ni admin ni conserge sortira aquest error
                header("Location: Formulari1.php?error=Usuari no reconegut");
                exit();
            }
        } else {
            // Contrasenya incorrecta
            header("Location: Formulari1.php?error=Usuari o contrasenya incorrectes");
            exit();
        }
    } else {
        // Usuari no s'ha trobat a la base de dades
        header("Location: Formulari1.php?error=Usuari o contrasenya incorrectes");
        exit();
    }
} else {
    header("Location: Formulari1.php");
    exit();
}
?>

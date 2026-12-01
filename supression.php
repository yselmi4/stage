<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'stage');

if (!$conn) {
    die('Échec de connexion : ' . mysqli_connect_error());
}

if(isset($_SESSION['id'])){
        $user = $_SESSION['id'];
        $methode="SESSION";
        $req2 = "DELETE FROM user WHERE U_id = '$user'";
        if (mysqli_query($conn, $req2)) {
            echo "Utilisature a ete supprimer";
        } else {
            echo "Erreur dans la requête : " . mysqli_error($conn);
        }
    }else{
         echo "Erreur : " . mysqli_error($conn);
    }

mysqli_close($conn);
?>
<button><a href="recherch.php">Retour a la recherch</a></button>
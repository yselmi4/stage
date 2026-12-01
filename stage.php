
<?php
$conn = mysqli_connect('localhost', 'root', '', 'stage');

if (!$conn) {
    die('Échec de connexion : ' . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['Userid'];
    $password = $_POST['password'];

    $req1 = mysqli_query($conn, "SELECT * FROM `user` WHERE U_id='$id' and U_password='$password' ");

    if ($req1) {
        echo "<p style='color:green;'>Donnees inserees avec succes.</p>";
    } else {
        echo "<p style='color:red;'>Erreur : " . mysqli_error($conn) . "</p>";
    }
}

mysqli_close($conn);
?>

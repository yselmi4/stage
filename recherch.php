<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Document</title>
  <link rel="stylesheet" href="recherch.css">
</head>
<body>
  <form action="" method="post">
    <div>
      <label>Userid</label>
      <input type="text" name="id" id="id" required />
      <button type="submit" name="rech">Rechercher</button>
    </div>
  </form>
</body>
</html>

<?php
$conn = mysqli_connect('localhost', 'root', '', 'stage');

if (!$conn) {
    die('Échec de connexion : ' . mysqli_connect_error());
}


if (isset($_POST['rech'])) {
   session_start() ;
   $userid = $_POST['id'];
  $_SESSION['id']=$userid;
    $req1 = mysqli_query($conn, "SELECT * FROM user WHERE U_id = '$userid'");?>
    <?php if ($req1) {
        if (mysqli_num_rows($req1) > 0) {?>
          <form action = 'supression.php' method = 'POST'>
          <form action = 'modification.php' method = 'POST'>
          <table border='1'>
            <tr>
                    <th >id</th>
                    <th>nom</th>
                    <th>prenom</th>
                    <th>tel</th>
                    <th>email</th>
                    <th>action</th>
                  </tr>

              <?php while ($row = mysqli_fetch_assoc($req1)) {
                $user = $row['U_id'];
                $nom = $row['nom'];
                $prenom = $row['prenom'];
                $tel = $row['tel'];
                $email = $row['email'];
                ?>
                <tr>
                        <td ><?php echo $user ;?></td>
                        <td><?php echo $nom ;?></td>
                        <td><?php echo $prenom ;?></td>
                        <td><?php echo $tel ;?></td>
                        <td><?php echo $email ;?></td>
                        <td><button type='submit' name='modif'>Modification</button>
                        <button type='submit' name='sup'>Supression</button></td>
                      </tr>
          
            </table>
            </form>
            </form>
          <?php 
          }}else{
            echo "Erreur : pas trouvee " . mysqli_error($conn);
          }
     }else {
        echo "Erreur dans la requête : " . mysqli_error($conn);
    }
        }
    mysqli_close($conn);
?>

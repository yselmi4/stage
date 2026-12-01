<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="ajout.css" />
</head>
<body>
    <?php
$conn = mysqli_connect('localhost', 'root', '', 'stage');

if (!$conn) {
    die('Échec de connexion : ' . mysqli_connect_error());
}

if(isset($_SESSION['id'])){
        $user = $_SESSION['id'];
        $methode="SESSION";

    $req1 = mysqli_query($conn, "SELECT * FROM `user` WHERE U_id='$id' ");

    if ($req1) {
        echo "Données insérées avec succès";
    } else {
        echo "<p style='color:red;'>Erreur : " . mysqli_error($conn) . "</p>";
    }
}else{
         echo "Erreur : " . mysqli_error($conn);
    }

mysqli_close($conn);
    ?>
      <form method="post" action="">
    <div class="container">
      <h1>Modification</h1>
      <p>Veuillez remplir ce formulaire pour modifer ton compte</p>
      <hr>

      <label for="id"><b>user_id</b></label>
      <input type="text" name="id" value="<?php echo $row['U_id']; ?>" required>

      <label for="nom"><b>Nom</b></label>
      <input type="text" name="nom" value="<?php echo $row['nom']; ?>" required>

      <label for="prenom"><b>Prénom</b></label>
      <input type="text" name="prenom" value="<?php echo $row['prenom']; ?>" required>

      <label for="numero"><b>Numéro</b></label>
      <input type="text" name="numero" value="<?php echo $row['tel']; ?>" required>

      <label for="email"><b>Email</b></label>
      <input type="text" name="email" value="<?php echo $row['email']; ?>" required>


      <button type="submit">Modification</button>
    </div>
    <div id="erreurs"></div>
  </form>
  <button><a href="recherch.php">Retour a la recherch</a></button>


























</body>
</html>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form"); // ou avec un ID comme #signupForm
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const nom = form.querySelector("[name='nom']").value.trim();
      const prenom = form.querySelector("[name='prenom']").value.trim();
      const numero = form.querySelector("[name='numero']").value.trim();
      const email = form.querySelector("[name='email']").value.trim();
      const password = form.querySelector("[name='password']").value.trim();

      let erreurs = [];

      if (nom === "") erreurs.push("Le nom est requis.");
      if (prenom === "") erreurs.push("Le prénom est requis.");

      const numeroRegex = /^[0-9]{8}$/; // exemple pour numéro tunisien à 8 chiffres
      if (!numeroRegex.test(numero)) erreurs.push("Le numéro est invalide (8 chiffres requis).");

      const emailRegex = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;
      if (!emailRegex.test(email)) erreurs.push("L'adresse email est invalide.");

      if (password.length < 6) erreurs.push("Le mot de passe doit contenir au moins 6 caractères.");

      const errorDiv = document.getElementById("erreurs");
      if (erreurs.length > 0) {
        errorDiv.innerHTML = erreurs.map(e => `<p style="color:red;">${e}</p>`).join("");
      } else {
        errorDiv.innerHTML = "";
        alert("Formulaire valide. Données prêtes à être envoyées !");
        // form.submit(); // à décommenter si tu veux envoyer les données
      }
    });
  });
</script>
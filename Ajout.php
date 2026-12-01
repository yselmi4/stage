<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Inscription simple</title>
  <link rel="stylesheet" href="ajout.css" />
</head>
<body>
  <form method="post" action="Ajout.php">
    <div class="container">
      <h1>Sign Up</h1>
      <p>Veuillez remplir ce formulaire pour créer un compte</p>
      <hr>

      <label for="nom"><b>Nom</b></label>
      <input type="text" name="nom" required>

      <label for="prenom"><b>Prénom</b></label>
      <input type="text" name="prenom" required>

      <label for="numero"><b>Numéro</b></label>
      <input type="text" name="numero" required>

      <label for="email"><b>Email</b></label>
      <input type="text" name="email" required>

      <label for="psw"><b>Password</b></label>
      <input type="password" name="psw" required>

      <button type="submit">Sign Up</button>
    </div>
    <div id="erreurs"></div>
  </form>

<?php
$conn = mysqli_connect('localhost', 'root', '', 'stage');
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $tel = $_POST['numero'];
    $email = $_POST['email'];
    $password = $_POST['psw'];

    $sql = "INSERT INTO user (U_password, nom, prenom, email, tel) VALUES ('$password', '$nom', '$prenom', '$email', '$tel')";

    if (mysqli_query($conn, $sql)) {
        echo "Inscription réussie.";
    } else {
        echo "Erreur : " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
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


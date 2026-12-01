<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Form</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="index">
  <div class="login-container"  >
    <img src="key.jpg" alt="" class="key">
    <form class="login-form" action="stage.php" method="post">
        <h2>Login Form</h2>
        <label for="username">User_id:</label>
        <input type="text" id="Userid" name="Userid" required />

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required />


      <button type="submit">Login</button>
      <div id="login-error"></div>
    </form>
  </div>
</body>
</html>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form"); // suppose que tu as une seule balise <form>
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const userId = form.querySelector("[name='user_id']").value.trim();
      const password = form.querySelector("[name='password']").value.trim();

      const errorDiv = document.getElementById("login-error");
      let errors = [];

      const idRegex = /^[0-9]{8}$/;
      if (!idRegex.test(userId)) {
        errors.push("L'identifiant doit contenir exactement 8 chiffres.");
      }

      if (password === "") {
        errors.push("Le mot de passe est requis.");
      }

      if (errors.length > 0) {
        errorDiv.innerHTML = errors.map(err => `<p style="color:red;">${err}</p>`).join("");
      } else {
        errorDiv.innerHTML = "";
        alert("Connexion réussie !");
        // form.submit(); // décommenter si vous souhaitez envoyer le formulaire
      }
    });
  });
</script>


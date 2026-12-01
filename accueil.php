<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accueil</title>
  <link rel="stylesheet" href="accueil.css" />
</head>
<body>

  <div class="navbar">
    <a href="#">Home</a>
    <a href="#">News</a>
    <div class="dropdown">
      <button class="dropbtn">Donnees
        <i class="fa fa-caret-down"></i>
      </button>
      <div class="dropdown-content">
        <a href="#" onclick="event.preventDefault(); chargerContenu('Ajout.php');">Ajout</a>
        <a href="#" onclick="event.preventDefault(); chargerContenu('recherch.php');">Rechercher</a>
      </div>
    </div>
  </div>

  <div id="contenu" style="padding: 20px;">
    <p>Bienvenue sur la page d'accueil.</p>
  </div>

  <script>
    function chargerContenu(page) {
      const xhr = new XMLHttpRequest();
      xhr.open("GET", page, true);
      xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
          document.getElementById("contenu").innerHTML = xhr.responseText;
        }
      };
      xhr.send();
    }
  </script>
</body>
</html>

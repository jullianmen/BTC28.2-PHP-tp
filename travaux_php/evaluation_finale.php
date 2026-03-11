<?php

$annuaire = ["Maxime"];
$annuaire[] = "Sophie";
$annuaire[] = "Bob";


$motDePasseAdmin = "Tyrolium26";

$ageMinimum = 18;


function afficherBadge($nom, $statut){
    echo "Badge généré : " . $nom . " - Statut : " . $statut . "<br>";
}


if (isset($_POST['prenom'])) {

    $prenom = $_POST['prenom'];
    $age = $_POST['age'];
    $code = $_POST['code'];
    $statut = $_POST['statut'];

    if ($age >= $ageMinimum && $code == $motDePasseAdmin){
        $annuaire[]= $prenom;
        echo "Bienvenue, " . $prenom . " a été ajouté !";
    }
    elseif ($age < $ageMinimum || $statut == "Stagiaire"){
        echo "Erreur : Accès non autorisé pour ce profil";
    }
    else{
        echo "Erreur : Mot de passe administrateur incorrect";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="evaluation_finale.php" method="post">
<input type="text" id="prenom" name="prenom" required>
<input type="number" id="age" name="age" required>
<input type="password" id="motDePasse" name="code" required>
<select name="statut" id="statut" required>
    <option value="Stagiaire" >Stagiaire</option>
    <option value="Admin" >Admin</option>
</select>
<button type="submit">Ajoutez au répertoire</button>
</form>

<h3>Annuaire de l'entreprise</h3>


<?php

foreach ($annuaire as $employe) {
    afficherBadge($employe, "Employé");
}

echo "<br>";

for ($i = 0; $i < 3; $i++) {
    echo "Emplacement bureau vide disponible... <br>";
}

echo "<br>";

$chargement = 0;

while ($chargement < 2) {
    echo "Synchronisation de la base de données... <br>";
    $chargement++;
}

?>

</body>
</html>
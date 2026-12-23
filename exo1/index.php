<?php
// Tableau associatif : la clé est le nom de l'étudiant, la valeur est sa moyenne
$etudiantsNote = array(
    "JOHN" => 9,
    "BOB" => 15.5,
    "RAYANE" => 7,
    "ROSIE" => 13
);

// Fonction avec un paramètre : retourne vrai si la note est supérieure ou égale à 10
function estAdmissible($note)
{
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        // Boucle foreach : on récupère la clé (nom) et la valeur (note) de chaque case
        foreach ($etudiantsNote as $nom => $note) {
            // Condition : on choisit la couleur selon le résultat de la fonction
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";
            } else {
                $couleur = "rgb(251,173,173)";
            }

            // Affichage de la ligne avec echo, le CSS est inline
            echo "<tr class='row'>";
            echo "<td class='etud'>$nom</td>";
            echo "<td class='note' style='background-color: $couleur;'>$note</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>

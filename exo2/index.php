<?php
// Tableau associatif à deux dimensions : nom du serveur => (cpu, ram, status)
$serveurs = array(
    "api-01"   => array("cpu" => 45, "ram" => 60, "status" => "1"),
    "api-02"   => array("cpu" => 92, "ram" => 78, "status" => "1"),
    "db-prod"  => array("cpu" => 70, "ram" => 95, "status" => "1"),
    "web-01"   => array("cpu" => 30, "ram" => 40, "status" => "1"),
    "web-02"   => array("cpu" => 55, "ram" => 65, "status" => "0"),
    "cache-01" => array("cpu" => 88, "ram" => 92, "status" => "1")
);

// Fonction qui calcule le score d'un serveur
function calculerScore($cpu, $ram)
{
    return 100 - ($cpu + $ram) / 2;
}

// Fonction qui vérifie si un serveur est critique (opérateur logique OU)
function estCritique($cpu, $ram)
{
    return $cpu > 85 || $ram > 90;
}

// Variables pour le résumé
$total_online_servers = 0;
$somme_scores = 0;
$best_score = -1;
$best_serv = "";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>
        <?php
        // Boucle foreach sur tous les serveurs
        foreach ($serveurs as $nom => $infos) {
            // Accès aux cases du sous-tableau avec leurs clés
            $cpu = $infos["cpu"];
            $ram = $infos["ram"];
            $score = calculerScore($cpu, $ram);

            // Condition : "1" veut dire online, "0" veut dire offline
            if ($infos["status"] == "1") {
                $status = "online";
                $total_online_servers++;
            } else {
                $status = "offline";
            }

            // Condition : on détermine l'état du serveur
            if (estCritique($cpu, $ram)) {
                $etat = "CRITIQUE";
            } elseif ($score >= 50) {
                $etat = "OK";
            } else {
                $etat = "ATTENTION";
            }

            // Couleur de la ligne : le status offline est prioritaire sur l'état
            if ($status == "offline") {
                $couleur = "rgb(200,200,200)";
            } elseif ($etat == "CRITIQUE") {
                $couleur = "rgb(255,180,180)";
            } elseif ($etat == "OK") {
                $couleur = "rgb(180,255,180)";
            } else {
                $couleur = "rgb(255,220,150)";
            }

            // Somme des scores pour la moyenne
            $somme_scores += $score;

            // Recherche du meilleur score
            if ($score > $best_score) {
                $best_score = $score;
                $best_serv = $nom;
            }

            // Affichage de la ligne avec echo, le CSS est inline
            echo "<tr class='row' style='background-color: $couleur;'>";
            echo "<td class='serveur'>$nom</td>";
            echo "<td class='cpu'>$cpu</td>";
            echo "<td class='ram'>$ram</td>";
            echo "<td class='status'>$status</td>";
            echo "<td class='score'>$score</td>";
            echo "<td class='etat'>$etat</td>";
            echo "</tr>";
        }

        // count() donne le nombre d'éléments du tableau
        $moy_scores = $somme_scores / count($serveurs);
        ?>
    </table>

    <h3>Résumé</h3>
    <p>Serveurs online: <span id="total_online_servers"><?php echo $total_online_servers; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $moy_scores; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo "$best_serv ($best_score)"; ?></span></p>
</body>
</html>

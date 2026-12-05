<?php

// Tableau associatif "serveurs" : clé = nom du serveur, valeur = tableau associatif
// avec cpu (%), ram (%), status ("1" online / "0" offline) (vu dans les slides 63-64)
$serveurs = array(
    'api-01'   => array('cpu' => 45, 'ram' => 60, 'status' => "1"),
    'api-02'   => array('cpu' => 92, 'ram' => 78, 'status' => "1"),
    'db-prod'  => array('cpu' => 70, 'ram' => 95, 'status' => "1"),
    'web-01'   => array('cpu' => 30, 'ram' => 40, 'status' => "1"),
    'web-02'   => array('cpu' => 55, 'ram' => 65, 'status' => "0"),
    'cache-01' => array('cpu' => 88, 'ram' => 92, 'status' => "1")
);

// Fonction avec paramètres et retour (vu dans le slide 71)
function calculerScore($cpu, $ram) {
    // Opérateurs arithmétiques : score = 100 - (cpu+ram)/2 (vu dans le slide 66)
    return 100 - ($cpu + $ram) / 2;
}

// Fonction qui retourne un booléen ; opérateur logique || (OU) et relationnels (vu dans le slide 66)
function estCritique($cpu, $ram) {
    return $cpu > 85 || $ram > 90;
}

// Variables pour le résumé (vu dans le slide 60)
$totalOnline = 0;
$sommeScores = 0;
$meilleurNom = "";
$meilleurScore = -1;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
<!-- PHP mélangé avec du HTML (vu dans les slides 27 et 58) -->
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
    // Boucle foreach sur un tableau associatif clé=>valeur (vu dans le slide 69)
    foreach ($serveurs as $nom => $infos) {
        // Accès au contenu d'un tableau associatif (vu dans le slide 64)
        $cpu = $infos['cpu'];
        $ram = $infos['ram'];
        $online = ($infos['status'] == "1");

        // Appel de fonctions (vu dans le slide 71)
        $score = calculerScore($cpu, $ram);
        $critique = estCritique($cpu, $ram);

        // Texte du status (condition if/else, vu dans le slide 67)
        if ($online) {
            $statusTexte = "online";
        } else {
            $statusTexte = "offline";
        }

        // Texte de l'état : CRITIQUE / OK / ATTENTION (conditions if / elseif / else, vu dans le slide 67)
        if ($critique) {
            $etat = "CRITIQUE";
        } elseif ($score >= 50) {
            $etat = "OK";
        } else {
            $etat = "ATTENTION";
        }

        // Couleur de fond conditionnelle (if / elseif / else, vu dans le slide 67)
        // Ordre de priorité : offline > critique > score >= 50 > sinon
        if (!$online) {
            $couleur = "rgb(200,200,200)";      // gris
        } elseif ($critique) {
            $couleur = "rgb(255,180,180)";      // rouge
        } elseif ($score >= 50) {
            $couleur = "rgb(180,255,180)";      // vert
        } else {
            $couleur = "rgb(255,220,150)";      // orange
        }

        // Calculs du résumé : incrémentation ++ et += (vu dans le slide 66)
        if ($online) {
            $totalOnline++;
        }
        $sommeScores += $score;
        // Recherche du meilleur score (condition, vu dans le slide 67)
        if ($score > $meilleurScore) {
            $meilleurScore = $score;
            $meilleurNom = $nom;
        }

        // Génération des lignes HTML ; concaténation avec le point (vu dans les slides 60-61)
        echo "<tr class=\"row\" style=\"background-color:$couleur;\">";
        echo "<td class=\"serveur\">" . $nom . "</td>";
        echo "<td class=\"cpu\">" . $cpu . "</td>";
        echo "<td class=\"ram\">" . $ram . "</td>";
        echo "<td class=\"status\">" . $statusTexte . "</td>";
        echo "<td class=\"score\">" . $score . "</td>";
        echo "<td class=\"etat\">" . $etat . "</td>";
        echo "</tr>";
    }

    // Score moyen : count() est une fonction native sur les tableaux (vu dans le slide 65)
    $moyenne = $sommeScores / count($serveurs);
    ?>
</table>

<h3>Résumé</h3>
<!-- Affichage des valeurs calculées avec echo (vu dans le slide 61) -->
<p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
<p>Score moyen: <span id="moy_scores"><?php echo round($moyenne, 1); ?></span></p>
<p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurNom . " (" . $meilleurScore . ")"; ?></span></p>
</body>
</html>
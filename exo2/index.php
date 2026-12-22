<?php

// Script PHP : balise <?php ... ? ( le slide 58)
// Chaque instruction se termine par un point virgule ( le slide 59)

// Tableau associatif de tableaux associatifs ( le slide 64)
// Clé = nom du serveur ; status : "1" = online, "0" = offline
$serveurs = [
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];

// Fonction avec paramètres et retour ( le slide 71)
// Opérateurs arithmétiques + / - ( le slide 66)
function calculerScore($cpu, $ram)
{
    // score = 100 - (cpu+ram)/2
    return 100 - ($cpu + $ram) / 2;
}

// Fonction : critique si cpu > 85 OU ram > 90 ( le slide 71)
// Opérateurs relationnels > et logique || ( le slide 66)
function estCritique($cpu, $ram)
{
    return $cpu > 85 || $ram > 90;
}

// Variables globales pour le résumé ( les slides 73 et 75)
$totalOnline   = 0;
$sommeScores   = 0;
$meilleurNom   = "";
$meilleurScore = -1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <!-- Code HTML mélangé avec du PHP ( les slides 27 et 58) -->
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
        // Boucle foreach sur un tableau associatif : clé => valeur (le slide 69)
        foreach ($serveurs as $nom => $info) {

            // Accès aux valeurs d'un tableau associatif ( le slide 64)
            $cpu = $info["cpu"];
            $ram = $info["ram"];

            // Opérateur relationnel == ( le slide 66)
            $online = ($info["status"] == "1");

            // Appel de la fonction calculerScore ( le slide 71)
            $score = calculerScore($cpu, $ram);

            // Texte de l'état : if / elseif / else ( le slide 67)
            if (estCritique($cpu, $ram)) {
                $etat = "CRITIQUE";
            } elseif ($score >= 50) {
                $etat = "OK";
            } else {
                $etat = "ATTENTION";
            }

            // Texte du status ( le slide 67)
            if ($online) {
                $statusTexte = "online";
            } else {
                $statusTexte = "offline";
            }

            // Couleur de fond conditionnelle, par ordre de priorité ( le slide 67)
            // L'opérateur logique ! (NON) est vu dans le slide 66
            if (!$online) {
                $couleur = "rgb(200,200,200)";      // offline -> gris
            } elseif (estCritique($cpu, $ram)) {
                $couleur = "rgb(255,180,180)";      // critique -> rouge
            } elseif ($score >= 50) {
                $couleur = "rgb(180,255,180)";      // score >= 50 -> vert
            } else {
                $couleur = "rgb(255,220,150)";      // sinon -> orange
            }

            // Calculs du résumé : incrémentation ++ ( le slide 66)
            if ($online) {
                $totalOnline++;
            }
            $sommeScores = $sommeScores + $score;

            // Recherche du meilleur score ( le slide 67)
            if ($score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurNom   = $nom;
            }
// Affichage avec echo et concaténation avec le point ( les slides 25 et 60)
            echo '<tr class="row" style="background-color:' . $couleur . ';">';
            echo '<td class="serveur">' . $nom . '</td>';
            echo '<td class="cpu">' . $cpu . '</td>';
            echo '<td class="ram">' . $ram . '</td>';
            echo '<td class="status">' . $statusTexte . '</td>';
            echo '<td class="score">' . $score . '</td>';
            echo '<td class="etat">' . $etat . '</td>';
            echo '</tr>';
        }

        // Fonction native count() (le slide 65) et division / (le slide 66)
        $moyenne = $sommeScores / count($serveurs);
        ?>
    </table>

    <h3>Résumé</h3>
    <!-- Affichage du résumé avec echo ( les slides 25 et 58) -->
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $moyenne; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurNom . " (" . $meilleurScore . ")"; ?></span></p>
</body>
</html>

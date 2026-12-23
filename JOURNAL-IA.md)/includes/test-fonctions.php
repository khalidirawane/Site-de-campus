<?php

require_once __DIR__ . '/includes/fonctions.php';

echo "<pre>";

// Tests de tronquer() demandés + cas limites
var_dump(tronquer("Probabilités et statistiques", 15));
var_dump(tronquer("Court", 80));
var_dump(tronquer("Unmotbeaucouptroplongpourlalimite", 10));
var_dump(tronquer("Éléphant très rapide", 12));

echo "\n";

// Tests de depuisQuand()
$ilYa10Min = (new DateTime())->modify('-10 minutes')->format('Y-m-d H:i:s');
$ilYa3Heures = (new DateTime())->modify('-3 hours')->format('Y-m-d H:i:s');
$hier = (new DateTime())->modify('-2 days')->format('Y-m-d H:i:s');

var_dump(depuisQuand($ilYa10Min));
var_dump(depuisQuand($ilYa3Heures));
var_dump(depuisQuand($hier));
var_dump(depuisQuand("date-invalide"));

echo "</pre>";

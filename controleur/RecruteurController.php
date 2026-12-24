<?php

function afficherDashboardRecruteur(): void
{
    exigerRole('RECRUTEUR');

    require_once __DIR__ . '/../vues/recruteur/dashboard.php';
}

?>
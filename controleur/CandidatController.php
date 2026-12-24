<?php


function afficherDashboardCandidat(): void
{
    exigerRole('CANDIDAT');

    require_once __DIR__ . '/../vues/candidat/dashboard.php';
}

?>
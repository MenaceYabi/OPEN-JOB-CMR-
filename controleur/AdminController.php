<?php

function afficherDashboardAdmin(): void
{
    exigerRole('ADMIN');

    require_once __DIR__ . '/../vues/administrateur/dashboard.php';
}
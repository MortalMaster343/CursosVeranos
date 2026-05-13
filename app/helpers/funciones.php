<?php

function generarFolio() {
    return "DEP-2026-" . rand(1000,9999);
}

function limpiar($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}
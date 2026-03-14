<?php

if (!function_exists('formatMontant')) {
    /**
     * Formate un montant en FCFA.
     */
    function formatMontant(float $montant): string
    {
        return number_format($montant, 0, ',', ' ') . ' FCFA';
    }
}

if (!function_exists('statutLabel')) {
    /**
     * Retourne le label lisible d'un statut.
     */
    function statutLabel(string $statut): string
    {
        return [
            'en_attente'     => 'En attente',
            'en_instruction' => 'En instruction',
            'approuve'       => 'Approuvé',
            'rejete'         => 'Rejeté',
            'decaisse'       => 'Décaissé',
            'en_cours'       => 'En cours',
            'en_retard'      => 'En retard',
            'solde'          => 'Soldé',
            'annule'         => 'Annulé',
        ][$statut] ?? ucfirst(str_replace('_', ' ', $statut));
    }
}

if (!function_exists('statutColor')) {
    /**
     * Retourne la couleur Bootstrap associée à un statut.
     */
    function statutColor(string $statut): string
    {
        return [
            'en_attente'     => 'warning',
            'en_instruction' => 'info',
            'approuve'       => 'primary',
            'rejete'         => 'secondary',
            'decaisse'       => 'info', // ou une couleur perso via CSS
            'en_cours'       => 'primary',
            'en_retard'      => 'danger',
            'solde'          => 'success',
            'annule'         => 'dark',
        ][$statut] ?? 'secondary';
    }
}

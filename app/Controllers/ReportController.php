<?php

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../Core/auth.php';
require_once __DIR__ . '/../Core/View.php';
require_once __DIR__ . '/../Models/Report.php';

final class ReportController
{
    public function index(): void
    {
        \init_database();
        \ensure_schema();
        $user = \require_login();
        $model = new \App\Models\Report();
        $events = $model->events();
        $eventId = (int) ($_GET['event_id'] ?? ($events[0]['id'] ?? 0));
        $event = $eventId ? $model->event($eventId) : null;
        $summary = $eventId ? $model->summary($eventId) : [];
        $hours = $eventId ? $model->hours($eventId) : [];
        $purchases = $eventId ? $model->purchases($eventId) : [];
        $spent = $eventId ? $model->spent($eventId) : [];
        $totalQty = array_sum(array_column($summary, 'quantity'));
        $totalCents = array_sum(array_column($summary, 'total'));
        $participants = (int) ($event['participants_count'] ?? 0);
        $suggestions = [];

        if ($participants > 0 && $totalQty > 0 && $totalQty / $participants < 1) {
            $suggestions[] = 'La consommation moyenne est faible : vérifiez que toutes les ventes ont bien été saisies.';
        }

        foreach ($purchases as $p) {
            $used = 0;
            foreach ($spent as $s) {
                if ($s['name'] === $p['name']) {
                    $used = (float) $s['quantity'];
                }
            }

            if ((float) $p['quantity'] > 0 && $used / $p['quantity'] < .5) {
                $suggestions[] = 'Réduire l’achat de ' . $p['name'] . ' : moins de la moitié du stock acheté a été consommée.';
            }
        }

        if (!$suggestions) {
            $suggestions[] = 'Les données sont encore insuffisantes pour proposer une optimisation fiable.';
        }

        \App\Core\View::render('pages/reports', compact(
            'user',
            'events',
            'eventId',
            'event',
            'summary',
            'hours',
            'purchases',
            'spent',
            'totalQty',
            'totalCents',
            'participants',
            'suggestions'
        ));
    }
}

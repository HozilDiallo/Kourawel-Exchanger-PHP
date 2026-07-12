<?php

namespace Controllers;

use Auth;
use Models\Transaction;
use Models\ExchangeRate;
use Models\Fee;
use Models\User;

class AdminController
{
    public function __construct()
    {
        Auth::requireAdmin();
    }

    public function dashboard(): void
    {
        $admin = Auth::user();
        $countryCode = $admin['country_code'] ?? '';

        $statusCounts = Transaction::countByCountryAndStatus($countryCode);
        $counts = [];
        foreach ($statusCounts as $row) {
            $counts[$row['status']] = (int)$row['count'];
        }

        $allTransactions = Transaction::findByAgentCountry($countryCode);
        $totalAmount = array_sum(array_column($allTransactions, 'amount_usd'));

        $recentTransactions = array_slice($allTransactions, 0, 10);

        layout('admin', 'admin.dashboard', [
            'title'             => 'Tableau de bord Admin',
            'counts'            => $counts,
            'totalAmount'       => $totalAmount,
            'recentTransactions'=> $recentTransactions,
            'admin'             => $admin,
        ]);
    }

    public function transactions(): void
    {
        $admin = Auth::user();
        $countryCode = $admin['country_code'] ?? '';

        $pending = Transaction::findByStatuses(['pending', 'confirmed']);
        $filtered = array_filter($pending, function($t) use ($countryCode) {
            return $t['user_country_code'] === $countryCode || $t['recipient_country_code'] === $countryCode;
        });

        layout('admin', 'admin.transactions', [
            'title'        => 'Transactions en attente',
            'transactions' => $filtered,
            'admin'        => $admin,
        ]);
    }

    public function updateTransactionStatus(): void
    {
        $admin = Auth::user();
        $txId = (int)($_POST['transaction_id'] ?? 0);
        $newStatus = $_POST['status'] ?? '';
        $agentType = $_POST['agent_type'] ?? '';

        $tx = Transaction::findById($txId);
        if (!$tx) {
            $_SESSION['errors'] = ['Transaction introuvable.'];
            redirect('/admin/transactions');
        }

        $validTransitions = ['pending' => ['confirmed', 'failed', 'cancelled'],
                             'confirmed' => ['completed', 'failed', 'cancelled']];

        if (!isset($validTransitions[$tx['status']]) || !in_array($newStatus, $validTransitions[$tx['status']])) {
            $_SESSION['errors'] = ['Transition de statut invalide.'];
            redirect('/admin/transactions');
        }

        if ($newStatus === 'confirmed' && $agentType !== 'agent_a') {
            $_SESSION['errors'] = ['Seul l\'agent du pays expéditeur peut confirmer.'];
            redirect('/admin/transactions');
        }

        if ($newStatus === 'completed' && $agentType !== 'agent_b') {
            $_SESSION['errors'] = ['Seul l\'agent du pays destinataire peut compléter.'];
            redirect('/admin/transactions');
        }

        Transaction::updateStatus($txId, $newStatus, $admin['id'], $agentType);
        $_SESSION['success'] = 'Statut mis à jour avec succès.';
        redirect('/admin/transactions');
    }

    public function others(): void
    {
        $admin = Auth::user();
        $countryCode = $admin['country_code'] ?? '';

        $transactions = Transaction::findByAgentCountry($countryCode);

        $senderIds = array_unique(array_column($transactions, 'user_id'));
        $senders = User::findByIds($senderIds);
        $senderMap = [];
        foreach ($senders as $s) {
            $senderMap[$s['id']] = $s['name'] . ' ' . $s['surname'];
        }

        layout('admin', 'admin.others', [
            'title'        => 'Toutes les transactions',
            'transactions' => $transactions,
            'senderMap'    => $senderMap,
        ]);
    }

    public function settings(): void
    {
        $rates = ExchangeRate::all();
        $fees  = Fee::all();
        layout('admin', 'admin.settings', [
            'title' => 'Paramètres',
            'rates' => $rates,
            'fees'  => $fees,
        ]);
    }

    public function saveExchangeRates(): void
    {
        $currency = strtoupper($_POST['currency_code'] ?? '');
        $rate     = (float)($_POST['rate_to_usd'] ?? 0);
        $source   = $_POST['source'] ?? 'manual';

        if (empty($currency) || $rate <= 0) {
            $_SESSION['errors'] = ['Données invalides.'];
            redirect('/admin/settings');
        }

        ExchangeRate::upsert($currency, $rate, $source);
        $_SESSION['success'] = 'Taux de change mis à jour.';
        redirect('/admin/settings');
    }

    public function saveTransactionFees(): void
    {
        $sender    = strtoupper($_POST['sender_country_code'] ?? '');
        $recipient = strtoupper($_POST['recipient_country_code'] ?? '');
        $fee       = (float)($_POST['fee'] ?? 0);

        if (empty($sender) || empty($recipient) || $fee < 0) {
            $_SESSION['errors'] = ['Données invalides.'];
            redirect('/admin/settings');
        }

        Fee::upsert($sender, $recipient, $fee);
        $_SESSION['success'] = 'Frais mis à jour.';
        redirect('/admin/settings');
    }

    public function deleteTransactionFee(int $id): void
    {
        Fee::delete($id);
        $_SESSION['success'] = 'Frais supprimé.';
        redirect('/admin/settings');
    }
}

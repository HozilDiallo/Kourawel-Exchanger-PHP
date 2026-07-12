<?php

namespace Controllers;

use Models\User;
use Models\Transaction;
use Models\ExchangeRate;
use Models\Fee;

class ApiController
{
    private function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function requireAdmin(): ?array
    {
        $userId = $_GET['adminId'] ?? $_POST['agentId'] ?? null;
        if (!$userId) return null;
        $user = User::findById((int)$userId);
        if (!$user || $user['role'] !== 'admin') return null;
        return $user;
    }

    public function getUsers(): void
    {
        $ids = $_GET['ids'] ?? '';
        if (is_string($ids)) $ids = explode(',', $ids);
        $ids = array_map('intval', array_filter($ids));
        if (empty($ids)) {
            $this->json([]);
            return;
        }
        $users = User::findByIds($ids);
        $this->json($users);
    }

    public function initiateTransfer(): void
    {
        $data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $txId = Transaction::create([
            'user_id'                => $data['userId'] ?? 0,
            'user_country_code'      => $data['userCountryCode'] ?? '',
            'recipient_country_code' => $data['recipientCountryCode'] ?? '',
            'recipient_phone_number' => $data['recipientPhoneNumber'] ?? '',
            'recipient_name'         => $data['recipientName'] ?? '',
            'amount_local'           => $data['amountLocal'] ?? 0,
            'currency_local'         => $data['currencyLocal'] ?? '',
            'amount_usd'             => $data['amountUsd'] ?? 0,
            'transaction_fee'        => $data['transactionFee'] ?? 0,
            'payment_method'         => $data['paymentMethod'] ?? '',
            'mobile_money_provider'  => $data['mobileMoneyProvider'] ?? null,
            'bank_transfer_provider' => $data['bankTransferProvider'] ?? null,
            'status'                 => 'pending',
        ]);

        sleep(1);
        Transaction::updateStatus($txId, 'confirmed');
        $tx = Transaction::findById($txId);
        $this->json(['success' => true, 'transaction' => $tx]);
    }

    public function getTransactions(): void
    {
        $userId = (int)($_GET['userId'] ?? 0);
        $adminId = (int)($_GET['adminId'] ?? 0);
        $adminCountryCode = $_GET['adminCountryCode'] ?? '';
        $statusFilter = $_GET['status'] ?? '';

        if ($userId) {
            $txs = Transaction::findByUserId($userId);
        } elseif ($adminId && $adminCountryCode) {
            $statuses = $statusFilter ? explode(',', $statusFilter) : null;
            $txs = Transaction::findByAgentCountry($adminCountryCode, $statuses);
        } else {
            $txs = Transaction::all();
        }

        $this->json($txs);
    }

    public function updateTransactionStatus(): void
    {
        $data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $txId = (int)($data['transactionId'] ?? 0);
        $newStatus = $data['newStatus'] ?? '';
        $agentId = (int)($data['agentId'] ?? 0);

        $tx = Transaction::findById($txId);
        if (!$tx) {
            $this->json(['error' => 'Transaction not found'], 404);
            return;
        }

        $agent = User::findById($agentId);
        if (!$agent || $agent['role'] !== 'admin') {
            $this->json(['error' => 'Unauthorized'], 403);
            return;
        }

        $validTransitions = ['pending' => ['confirmed', 'failed', 'cancelled'],
                             'confirmed' => ['completed', 'failed', 'cancelled']];

        if (!isset($validTransitions[$tx['status']]) || !in_array($newStatus, $validTransitions[$tx['status']])) {
            $this->json(['error' => 'Invalid status transition'], 400);
            return;
        }

        $agentType = '';
        if ($newStatus === 'confirmed') $agentType = 'agent_a';
        elseif ($newStatus === 'completed') $agentType = 'agent_b';
        else $agentType = ($agent['country_code'] === $tx['user_country_code']) ? 'agent_a' : 'agent_b';

        Transaction::updateStatus($txId, $newStatus, $agentId, $agentType);
        $this->json(['success' => true]);
    }

    public function generatePdf(int $id): void
    {
        $tx = Transaction::findById($id);
        if (!$tx) {
            $this->json(['error' => 'Transaction not found'], 404);
            return;
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="transaction-' . $id . '.pdf"');

        $html = view('user.transaction-pdf', ['tx' => $tx], true);

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->render();
        $dompdf->stream("transaction-$id.pdf");
    }

    public function getExchangeRates(): void
    {
        $this->json(ExchangeRate::all());
    }

    public function saveExchangeRates(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $rates = $data['rates'] ?? [];
        foreach ($rates as $r) {
            ExchangeRate::upsert($r['currency'], (float)$r['rate'], $r['source'] ?? 'api');
        }
        $this->json(['success' => true]);
    }

    public function getTransactionFees(): void
    {
        $this->json(Fee::all());
    }

    public function saveTransactionFees(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $fees = $data['fees'] ?? [];
        foreach ($fees as $f) {
            Fee::upsert($f['senderCountry'], $f['recipientCountry'], (float)$f['fee']);
        }
        $this->json(['success' => true]);
    }

    public function getCountries(): void
    {
        $this->json(require __DIR__ . '/../countries.php');
    }
}

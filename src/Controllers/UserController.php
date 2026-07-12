<?php

namespace Controllers;

use Auth;
use Models\Transaction;
use Models\ExchangeRate;
use Models\Fee;
use Models\User;

class UserController
{
    public function __construct()
    {
        Auth::requireAuth();
        if (Auth::user()['role'] !== 'user') {
            http_response_code(403);
            view('errors.403');
            exit;
        }
    }

    public function dashboard(): void
    {
        $userId = Auth::id();
        $transactions = Transaction::findByUserId($userId);
        $totalSent = array_sum(array_column($transactions, 'amount_usd'));
        $pendingCount = count(array_filter($transactions, fn($t) => $t['status'] === 'pending'));
        $completedCount = count(array_filter($transactions, fn($t) => $t['status'] === 'completed'));

        layout('user', 'user.dashboard', [
            'title'          => 'Tableau de bord',
            'transactions'   => $transactions,
            'totalSent'      => $totalSent,
            'pendingCount'   => $pendingCount,
            'completedCount' => $completedCount,
        ]);
    }

    public function transactionForm(): void
    {
        $rates = ExchangeRate::all();
        $fees  = Fee::all();
        layout('user', 'user.transaction', [
            'title' => 'Nouveau transfert',
            'rates' => $rates,
            'fees'  => $fees,
        ]);
    }

    public function initiateTransaction(): void
    {
        $userId = Auth::id();
        $user   = Auth::user();
        $amountLocal = (float)($_POST['amount_local'] ?? 0);
        $recipientCountry = $_POST['recipient_country_code'] ?? '';
        $senderCountry = $user['country_code'] ?? '';

        $countryRow = \Database::fetch('SELECT currency FROM countries WHERE code = ?', [$senderCountry]);
        $currency = $countryRow['currency'] ?? $senderCountry;

        $rate = ExchangeRate::findByCurrency($currency);
        $amountUsd = $rate ? round($amountLocal / (float)$rate['rate_to_usd'], 2) : 0;

        $feeConfig = Fee::findByCorridor($senderCountry, $recipientCountry);
        $feePct = $feeConfig ? (float)$feeConfig['fee'] : 0;
        $fee = round($amountUsd * $feePct / 100, 2);

        $data = [
            'user_id'                => $userId,
            'user_country_code'      => $senderCountry,
            'recipient_country_code' => $recipientCountry,
            'recipient_phone_number' => $_POST['recipient_phone_number'] ?? '',
            'recipient_name'         => $_POST['recipient_name'] ?? '',
            'amount_local'           => $amountLocal,
            'currency_local'         => $currency,
            'amount_usd'             => $amountUsd,
            'transaction_fee'        => $fee,
            'payment_method'         => $_POST['payment_method'] ?? '',
            'mobile_money_provider'  => $_POST['mobile_money_provider'] ?? null,
            'bank_transfer_provider' => $_POST['bank_transfer_provider'] ?? null,
        ];

        $errors = validate($data, [
            'recipient_country_code' => 'required',
            'recipient_phone_number' => 'required',
            'recipient_name'         => 'required',
            'amount_local'           => 'required|numeric',
            'payment_method'         => 'required',
        ]);

        if (!empty($errors)) {
            jsonResponse(['success' => false, 'errors' => $errors], 422);
            return;
        }

        $txId = Transaction::create(array_merge($data, ['status' => 'pending']));

        sleep(1);
        Transaction::updateStatus($txId, 'confirmed');

        $tx = Transaction::findById($txId);
        jsonResponse(['success' => true, 'transaction' => $tx]);
    }

    public function history(): void
    {
        $userId = Auth::id();
        $transactions = Transaction::findByUserId($userId);
        layout('user', 'user.history', [
            'title'        => 'Historique des transferts',
            'transactions' => $transactions,
        ]);
    }

    public function profileForm(): void
    {
        $user = Auth::user();
        layout('user', 'user.profile', [
            'title' => 'Mon profil',
            'user'  => $user,
        ]);
    }

    public function updateProfile(): void
    {
        $userId = Auth::id();
        $data = [
            'name'        => $_POST['name'] ?? Auth::user()['name'],
            'surname'     => $_POST['surname'] ?? Auth::user()['surname'],
            'phone_number'=> $_POST['phone_number'] ?? Auth::user()['phone_number'],
            'country'     => $_POST['country'] ?? Auth::user()['country'],
            'country_code'=> $_POST['country_code'] ?? Auth::user()['country_code'],
        ];

        if (!empty($_FILES['profile_picture']['tmp_name'])) {
            $uploadDir = __DIR__ . '/../../public/uploads/avatars/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
            $filename = $userId . '-' . time() . '.' . $ext;
            move_uploaded_file($_FILES['profile_picture']['tmp_name'], $uploadDir . $filename);
            $data['profile_picture_url'] = '/uploads/avatars/' . $filename;
        }

        User::update($userId, $data);
        $updated = User::findById($userId);
        unset($updated['password_hash'], $updated['remember_token'], $updated['reset_token'], $updated['reset_token_expires']);
        Auth::login($updated);

        $_SESSION['success'] = 'Profil mis à jour.';
        redirect('/user/profile');
    }

    public function downloadPdf(int $id): void
    {
        $tx = Transaction::findById($id);
        if (!$tx || $tx['user_id'] != Auth::id()) {
            http_response_code(404);
            echo "Transaction introuvable.";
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
}

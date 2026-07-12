USE kourawel_exchanger;

-- Utilisateurs de test
INSERT INTO users (name, surname, email, phone_number, country, country_code, role, password_hash, is_active) VALUES
('Admin', 'Sarr', 'admin@kourawel.com', '+221771234567', 'Senegal', 'SEN', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('Fatou', 'Diop', 'fatou@test.com', '+221781234567', 'Senegal', 'SEN', 'user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('Modou', 'Ndiaye', 'modou@test.com', '+220761234567', 'Gambia', 'GMB', 'user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Taux de change (vs USD)
INSERT INTO exchange_rates (currency_code, rate_to_usd, source) VALUES
('XOF', 600.50, 'BCEAO'),
('XAF', 600.50, 'BEAC'),
('GMD', 65.00, 'CBG'),
('GHS', 12.50, 'BOG'),
('EUR', 0.92, 'ECB'),
('GBP', 0.79, 'BOE'),
('TRY', 30.00, 'CBRT');

-- Frais par corridor
INSERT INTO fees (sender_country_code, recipient_country_code, fee) VALUES
('SEN', 'GMB', 2.5),
('SEN', 'GHA', 3.0),
('SEN', 'CMR', 2.5),
('SEN', 'FRA', 3.5),
('GMB', 'SEN', 2.0),
('GMB', 'GHA', 2.5),
('GHA', 'SEN', 2.5),
('FRA', 'SEN', 4.0),
('TUR', 'SEN', 4.5);

-- Pays actifs
INSERT INTO countries (code, name, dial_code, currency, is_active) VALUES
('SEN', 'Senegal', '+221', 'XOF', 1),
('GMB', 'Gambia', '+220', 'GMD', 1),
('GIN', 'Guinea', '+224', 'GNF', 1),
('GHA', 'Ghana', '+233', 'GHS', 1),
('CMR', 'Cameroon', '+237', 'XAF', 1),
('FRA', 'France', '+33', 'EUR', 1),
('TUR', 'Turkey', '+90', 'TRY', 1);

-- Transactions de test
INSERT INTO transactions (user_id, user_country_code, recipient_country_code, recipient_phone_number, recipient_name, amount_local, currency_local, amount_usd, transaction_fee, payment_method, status, created_at) VALUES
(2, 'SEN', 'GMB', '+22076111111', 'Aminata Ba', 30000, 'XOF', 49.96, 1.25, 'mobileMoney', 'completed', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 'SEN', 'GMB', '+22076222222', 'Ousmane Sene', 50000, 'XOF', 83.26, 2.08, 'mobileMoney', 'completed', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(3, 'GMB', 'SEN', '+22177111111', 'Marietou Diallo', 2000, 'GMD', 30.77, 0.62, 'mobileMoney', 'confirmed', DATE_SUB(NOW(), INTERVAL 12 HOUR)),
(2, 'SEN', 'GHA', '+23350111111', 'Kwame Asante', 75000, 'XOF', 124.90, 3.75, 'bankTransfer', 'pending', DATE_SUB(NOW(), INTERVAL 6 HOUR)),
(3, 'GMB', 'SEN', '+22177222222', 'Aissatou Fall', 5000, 'GMD', 76.92, 1.54, 'mobileMoney', 'pending', DATE_SUB(NOW(), INTERVAL 3 HOUR));

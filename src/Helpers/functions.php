<?php

function view(string $view, array $data = [], bool $return = false)
{
    extract($data);
    $path = __DIR__ . '/../../views/' . str_replace('.', '/', $view) . '.php';
    if (!file_exists($path)) {
        throw new RuntimeException("View not found: $view");
    }
    if ($return) {
        ob_start();
        require $path;
        return ob_get_clean();
    }
    require $path;
}

function layout(string $layout, string $view, array $data = []): void
{
    view("layouts.$layout", array_merge($data, ['_innerView' => $view, '_innerData' => $data]));
}

function jsonResponse(mixed $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function sessionFlash(string $key, ?string $value = null): ?string
{
    if ($value !== null) {
        $_SESSION['_flash'][$key] = $value;
        return null;
    }
    $val = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $val;
}

function csrf_token(): string
{
    if (empty($_SESSION['_token'])) {
        $_SESSION['_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_token'];
}

function verify_csrf(string $token): bool
{
    return hash_equals($_SESSION['_token'] ?? '', $token);
}

function validate(array $data, array $rules): array
{
    $errors = [];
    foreach ($rules as $field => $ruleSet) {
        $ruleList = is_array($ruleSet) ? $ruleSet : explode('|', $ruleSet);
        $value    = $data[$field] ?? '';

        foreach ($ruleList as $rule) {
            if ($rule === 'required' && trim((string)$value) === '') {
                $errors[$field][] = "Le champ $field est requis.";
            }
            if (str_starts_with($rule, 'min:') && strlen((string)$value) < (int)substr($rule, 4)) {
                $errors[$field][] = "Le champ $field doit contenir au moins " . substr($rule, 4) . " caractères.";
            }
            if (str_starts_with($rule, 'max:') && strlen((string)$value) > (int)substr($rule, 4)) {
                $errors[$field][] = "Le champ $field doit contenir au maximum " . substr($rule, 4) . " caractères.";
            }
            if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[$field][] = "Le champ $field doit être un email valide.";
            }
            if ($rule === 'numeric' && !is_numeric($value)) {
                $errors[$field][] = "Le champ $field doit être numérique.";
            }
            if (str_starts_with($rule, 'same:') && $value !== ($data[substr($rule, 5)] ?? '')) {
                $errors[$field][] = "Les champs ne correspondent pas.";
            }
        }
    }
    return $errors;
}

function oldInput(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function storeOldInput(array $data): void
{
    $_SESSION['_old'] = $data;
}

function clearOldInput(): void
{
    unset($_SESSION['_old']);
}

function Database(): PDO
{
    return \Database::getInstance();
}

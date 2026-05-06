<?php

session_start();

/**
 * Handle login requests.
 *
 * @param array $data
 * @return array
 */
function login(array $data): array
{
    $username = trim($data['username'] ?? '');
    $password = $data['password'] ?? '';

    if ($username === '' || $password === '') {
        return [
            'success' => false,
            'message' => 'Username and password are required.',
        ];
    }

    $user = findUserByUsername($username);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return [
            'success' => false,
            'message' => 'Invalid username or password.',
        ];
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    return [
        'success' => true,
        'message' => 'Login successful.',
        'user' => [
            'id' => $user['id'],
            'username' => $user['username'],
        ],
    ];
}

/**
 * Example user lookup.
 * Replace this with a real database query.
 *
 * @param string $username
 * @return array|null
 */
function findUserByUsername(string $username): ?array
{
    $users = [
        'admin' => [
            'id' => 1,
            'username' => 'admin',
            'password_hash' => password_hash('secret123', PASSWORD_DEFAULT),
        ],
    ];

    return $users[$username] ?? null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    header('Content-Type: application/json');
    echo json_encode(login(is_array($input) ? $input : $_POST));
}

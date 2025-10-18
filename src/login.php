<?php
// File: login.php

include 'index.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $response = [
            'isSuccess' => false,
            'message' => 'Username dan password wajib diisi!',
            'data' => null
        ];
    } else {
        // Menyiapkan query untuk mencari user berdasarkan username
        $sql = "SELECT id, username, password, nama_lengkap FROM users WHERE username = ? LIMIT 1";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Memverifikasi password
            if (password_verify($password, $user['password'])) {
                // Hapus password dari data sebelum dikirim sebagai response
                unset($user['password']); 
                $response = [
                    'isSuccess' => true,
                    'message' => 'Login berhasil!',
                    'data' => $user
                ];
            } else {
                $response = [
                    'isSuccess' => false,
                    'message' => 'Password salah!',
                    'data' => null
                ];
            }
        } else {
            $response = [
                'isSuccess' => false,
                'message' => 'Username tidak ditemukan!',
                'data' => null
            ];
        }
        $stmt->close();
    }
} else {
    $response = [
        'isSuccess' => false,
        'message' => 'Metode request tidak valid!',
        'data' => null
    ];
}

$con->close();
echo json_encode($response);
?>
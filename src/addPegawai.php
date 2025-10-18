<?php
// File: add_pegawai.php

include 'index.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {    
    $nama_pegawai = $_POST['name'];
    $role = $_POST['role'];
    $phone = $_POST['phone'];    
    $email = $_POST['email'];
    $department = $_POST['department'];

    $sql = "INSERT INTO pegawai (name, role, phone, email, department) VALUES (?, ?, ?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sssss", $nama_pegawai, $role, $phone, $email, $department);

    if ($stmt->execute()) {
        $response = [
            'isSuccess' => true,
            'message' => 'Data pegawai berhasil ditambahkan!',
            'data' => null
        ];
    } else {
        $response = [
            'isSuccess' => false,
            'message' => 'Gagal menambahkan data: ' . $stmt->error,
            'data' => null
        ];
    }
    $stmt->close();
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
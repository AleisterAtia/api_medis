<?php
// File: delete_pegawai.php

include 'index.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    if (empty($id)) {
        $response = [
            'isSuccess' => false,
            'message' => 'ID pegawai wajib diisi!',
            'data' => null
        ];
    } else {
        $sql = "DELETE FROM pegawai WHERE id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $response = [
                    'isSuccess' => true,
                    'message' => 'Data pegawai berhasil dihapus!',
                    'data' => null
                ];
            } else {
                $response = [
                    'isSuccess' => false,
                    'message' => 'ID pegawai tidak ditemukan.',
                    'data' => null
                ];
            }
        } else {
            $response = [
                'isSuccess' => false,
                'message' => 'Gagal menghapus data: ' . $stmt->error,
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
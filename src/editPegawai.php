<?php
// File: edit_pegawai.php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

header('Content-Type: application/json');

include 'index.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ID pegawai yang akan diubah, biasanya dikirim via POST juga
    $id = $_POST['id']; 
    $name = $_POST['name'];    
    $role = $_POST['role'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $department = $_POST['department'];    

    $sql = "UPDATE pegawai SET name=?, role=?, phone=?, email=?, department=? WHERE id=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sssssi", $name, $role, $phone, $email, $department, $id);

    if ($stmt->execute()) {
        // Cek apakah ada baris yang terpengaruh
        if ($stmt->affected_rows > 0) {
            $response = [
                'isSuccess' => true,
                'message' => 'Data pegawai berhasil diubah!',
                'data' => null
            ];
        } else {
            $response = [
                'isSuccess' => false,
                'message' => 'Tidak ada perubahan data atau ID tidak ditemukan.',
                'data' => null
            ];
        }
    } else {
        $response = [
            'isSuccess' => false,
            'message' => 'Gagal mengubah data: ' . $stmt->error,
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
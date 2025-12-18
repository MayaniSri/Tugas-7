<?php
// views/index.php

require_once '../config/Database.php';
require_once '../models/Mahasiswa.php';

// Initialize
$database = new Database();
$db = $database->getConnection();
$mahasiswa = new Mahasiswa($db);

// Get all data
$data_mahasiswa = $mahasiswa->read();

// Get data for edit
$edit_data = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $edit_data = $mahasiswa->readOne($_GET['id']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Mahasiswa - OOP PHP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        .header p {
            opacity: 0.9;
        }
        .content {
            padding: 30px;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .form-container {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .form-container h2 {
            margin-bottom: 20px;
            color: #667eea;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
        }
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        .btn-warning:hover {
            background: #e0a800;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
            margin-left: 10px;
        }
        .btn-cancel:hover {
            background: #5a6268;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        table th, table td {
            padding: 15px;
            text-align: left;
        }
        table tbody tr {
            border-bottom: 1px solid #ddd;
            transition: background 0.3s;
        }
        table tbody tr:hover {
            background: #f8f9fa;
        }
        .actions {
            display: flex;
            gap: 10px;
        }
        .no-data {
            text-align: center;
            padding: 50px;
            color: #999;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 CRUD Mahasiswa</h1>
            <p>Aplikasi Manajemen Data Mahasiswa dengan OOP PHP</p>
        </div>

        <div class="content">
            <?php
            // Display messages
            if (isset($_GET['message'])) {
                switch ($_GET['message']) {
                    case 'success_create':
                        echo '<div class="alert alert-success">✅ Data mahasiswa berhasil ditambahkan!</div>';
                        break;
                    case 'success_update':
                        echo '<div class="alert alert-success">✅ Data mahasiswa berhasil diupdate!</div>';
                        break;
                    case 'success_delete':
                        echo '<div class="alert alert-success">✅ Data mahasiswa berhasil dihapus!</div>';
                        break;
                    case 'error_create':
                    case 'error_update':
                    case 'error_delete':
                        echo '<div class="alert alert-error">❌ Terjadi kesalahan! Silakan coba lagi.</div>';
                        break;
                }
            }
            ?>

            <!-- Form Input/Edit -->
            <div class="form-container">
                <h2><?php echo $edit_data ? '✏️ Edit Data Mahasiswa' : '➕ Tambah Data Mahasiswa'; ?></h2>
                <form action="../controllers/MahasiswaController.php" method="POST">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap:</label>
                        <input type="text" id="nama" name="nama" 
                               value="<?php echo $edit_data ? $edit_data['nama'] : ''; ?>" 
                               required placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="form-group">
                        <label for="nim">NIM:</label>
                        <input type="text" id="nim" name="nim" 
                               value="<?php echo $edit_data ? $edit_data['nim'] : ''; ?>" 
                               required placeholder="Masukkan NIM">
                    </div>

                    <div class="form-group">
                        <label for="jurusan">Jurusan:</label>
                        <input type="text" id="jurusan" name="jurusan" 
                               value="<?php echo $edit_data ? $edit_data['jurusan'] : ''; ?>" 
                               required placeholder="Masukkan jurusan">
                    </div>

                    <div class="form-group">
                        <?php if ($edit_data): ?>
                            <button type="submit" name="update" class="btn btn-success">💾 Update Data</button>
                            <a href="index.php" class="btn btn-cancel">❌ Batal</a>
                        <?php else: ?>
                            <button type="submit" name="create" class="btn btn-primary">➕ Tambah Data</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Tabel Data -->
            <h2 style="margin-bottom: 15px; color: #667eea;">📋 Daftar Mahasiswa</h2>
            <?php if (count($data_mahasiswa) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Jurusan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($data_mahasiswa as $row): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td><?php echo htmlspecialchars($row['nim']); ?></td>
                                <td><?php echo htmlspecialchars($row['jurusan']); ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="index.php?action=edit&id=<?php echo $row['id']; ?>" 
                                           class="btn btn-warning">✏️ Edit</a>
                                        <a href="../controllers/MahasiswaController.php?action=delete&id=<?php echo $row['id']; ?>" 
                                           class="btn btn-danger"
                                           onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-data">
                    📭 Belum ada data mahasiswa. Silakan tambahkan data baru!
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php
require_once __DIR__ . '/../models/PenyewaModel.php';

class PenyewaController {
    private $model;

    public function __construct($pdo) {
        $this->model = new PenyewaModel($pdo);
    }

    public function index() {
        $pesanError = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['aksi'] === 'tambah') {
            try {
                $this->model->tambah([
                    'nama'         => $_POST['nama'],
                    'no_telp'      => $_POST['no_telp'],
                    'alamat'       => $_POST['alamat'],
                    'no_identitas' => $_POST['no_identitas']
                ]);
                header("Location: penyewa.php");
                exit;
            } catch (PDOException $e) {
                $pesanError = "Gagal menambah data (No. Identitas/NIK mungkin sudah terdaftar).";
            }
        }

        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['aksi'] === 'edit') {
            try {
                $this->model->update([
                    'id_penyewa'   => $_POST['id_penyewa'],
                    'nama'         => $_POST['nama'],
                    'no_telp'      => $_POST['no_telp'],
                    'alamat'       => $_POST['alamat'],
                    'no_identitas' => $_POST['no_identitas']
                ]);
                header("Location: penyewa.php");
                exit;
            } catch (PDOException $e) {
                $pesanError = "Gagal memperbarui data.";
            }
        }

       
        if (isset($_GET['hapus'])) {
            try {
                $this->model->hapus($_GET['hapus']);
                header("Location: penyewa.php");
                exit;
            } catch (PDOException $e) {
                $pesanError = "Penyewa tidak bisa dihapus karena masih memiliki riwayat transaksi sewa.";
            }
        }

        $dataEdit = null;
        if (isset($_GET['edit'])) {
            $dataEdit = $this->model->getById($_GET['edit']);
        }

        $daftarPenyewa = $this->model->getAll();
        return compact('daftarPenyewa', 'dataEdit', 'pesanError');
    }
}

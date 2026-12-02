<?php
require_once __DIR__ . '/../models/TransaksiModel.php';

class TransaksiController {
    private $model;

    public function __construct($pdo) {
        $this->model = new TransaksiModel($pdo);
    }

    public function index() {
        $pesanError = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['aksi'] === 'tambah') {
            try {
                $this->model->tambah([
                    'id_penyewa'     => $_POST['id_penyewa'],
                    'tanggal_sewa'   => $_POST['tanggal_sewa'],
                    'tanggal_kembali'=> $_POST['tanggal_kembali'],
                    'status'         => $_POST['status']
                ]);

                header("Location: transaksi.php");
                exit;

            } catch (PDOException $e) {
                $pesanError = "Gagal nambah transaksi.";
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['aksi'] === 'edit') {
            try {
                $this->model->update([
                    'id_transaksi'   => $_POST['id_transaksi'],
                    'id_penyewa'     => $_POST['id_penyewa'],
                    'tanggal_sewa'   => $_POST['tanggal_sewa'],
                    'tanggal_kembali'=> $_POST['tanggal_kembali'],
                    'status'         => $_POST['status']
                ]);

                header("Location: transaksi.php");
                exit;

            } catch (PDOException $e) {
                $pesanError = "Gagal memperbarui transaksi.";
            }
        }

        if (isset($_GET['hapus'])) {
            try {
                $this->model->hapus($_GET['hapus']);
                header("Location: transaksi.php");
                exit;

            } catch (PDOException $e) {
                $pesanError = "Gagal menghapus transaksi.";
            }
        }

        $dataEdit = null;

        if (isset($_GET['edit'])) {
            $dataEdit = $this->model->getById($_GET['edit']);
        }

        $daftarTransaksi = $this->model->getAll();

        return compact('daftarTransaksi', 'dataEdit', 'pesanError');
    }
}

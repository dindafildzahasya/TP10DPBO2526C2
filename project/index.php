<?php

require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/Models/LayananModel.php';
require_once __DIR__ . '/Models/PelangganModel.php';
require_once __DIR__ . '/Models/PesananModel.php';
require_once __DIR__ . '/Models/PembayaranModel.php';

require_once __DIR__ . '/ViewModels/LayananViewModel.php';
require_once __DIR__ . '/ViewModels/PelangganViewModel.php';
require_once __DIR__ . '/ViewModels/PesananViewModel.php';
require_once __DIR__ . '/ViewModels/PembayaranViewModel.php';

$entity = $_GET['entity'] ?? 'layanan';
$action = $_GET['action'] ?? 'list';

$pageTitle = 'LaundryFlow';
$content = '';

if ($entity === 'layanan') {
    $model = new LayananModel($pdo);
    $vm = new LayananViewModel($model);
    $pageTitle = 'Layanan';

    switch ($action) {
        case 'list':
            $content = $vm->renderList();
            break;
        case 'add':
            $content = $vm->renderForm();
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            $content = $vm->renderForm($id);
            break;
        case 'store':
            $vm->addLayanan($_POST);
            header('Location: index.php?entity=layanan&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->updateLayanan($id, $_POST);
            header('Location: index.php?entity=layanan&action=list');
            exit;
        case 'delete':
            $id = (int) ($_POST['id'] ?? 0);
            $vm->deleteLayanan($id);
            header('Location: index.php?entity=layanan&action=list');
            exit;
        default:
            $content = 'Invalid action.';
            break;
    }
} elseif ($entity === 'pelanggan') {
    $model = new PelangganModel($pdo);
    $vm = new PelangganViewModel($model);
    $pageTitle = 'Pelanggan';

    switch ($action) {
        case 'list':
            $content = $vm->renderList();
            break;
        case 'add':
            $content = $vm->renderForm();
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            $content = $vm->renderForm($id);
            break;
        case 'store':
            $vm->addPelanggan($_POST);
            header('Location: index.php?entity=pelanggan&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->updatePelanggan($id, $_POST);
            header('Location: index.php?entity=pelanggan&action=list');
            exit;
        case 'delete':
            $id = (int) ($_POST['id'] ?? 0);
            $vm->deletePelanggan($id);
            header('Location: index.php?entity=pelanggan&action=list');
            exit;
        default:
            $content = 'Invalid action.';
            break;
    }
} elseif ($entity === 'pesanan') {
    $pesananModel = new PesananModel($pdo);
    $layananModel = new LayananModel($pdo);
    $pelangganModel = new PelangganModel($pdo);
    $vm = new PesananViewModel($pesananModel, $layananModel, $pelangganModel);
    $pageTitle = 'Pesanan';

    switch ($action) {
        case 'list':
            $content = $vm->renderList();
            break;
        case 'add':
            $content = $vm->renderForm();
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            $content = $vm->renderForm($id);
            break;
        case 'store':
            $vm->addPesanan($_POST);
            header('Location: index.php?entity=pesanan&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->updatePesanan($id, $_POST);
            header('Location: index.php?entity=pesanan&action=list');
            exit;
        case 'delete':
            $id = (int) ($_POST['id'] ?? 0);
            $vm->deletePesanan($id);
            header('Location: index.php?entity=pesanan&action=list');
            exit;
        default:
            $content = 'Invalid action.';
            break;
    }
} elseif ($entity === 'pembayaran') {
    $pembayaranModel = new PembayaranModel($pdo);
    $pesananModel = new PesananModel($pdo);
    $vm = new PembayaranViewModel($pembayaranModel, $pesananModel);
    $pageTitle = 'Pembayaran';

    switch ($action) {
        case 'list':
            $content = $vm->renderList();
            break;
        case 'add':
            $content = $vm->renderForm();
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            $content = $vm->renderForm($id);
            break;
        case 'store':
            $vm->addPembayaran($_POST);
            header('Location: index.php?entity=pembayaran&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->updatePembayaran($id, $_POST);
            header('Location: index.php?entity=pembayaran&action=list');
            exit;
        case 'delete':
            $id = (int) ($_POST['id'] ?? 0);
            $vm->deletePembayaran($id);
            header('Location: index.php?entity=pembayaran&action=list');
            exit;
        default:
            $content = 'Invalid action.';
            break;
    }
} else {
    http_response_code(404);
    $pageTitle = 'Halaman Tidak Ditemukan';
    $content = 'Invalid entity.';
}

$layout = file_get_contents(__DIR__ . '/Views/layout.html');

if ($layout === false) {
    die('File layout.html tidak dapat dibaca.');
}

$layout = str_replace(
    ['{{PAGE_TITLE}}', '{{CONTENT}}'],
    [htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'), $content],
    $layout
);

echo $layout;

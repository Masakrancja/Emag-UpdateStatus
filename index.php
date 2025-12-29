<?php

declare(strict_types=1);

$config = require_once 'src/config.php';
$configApi = require_once 'src/configApi.php';
require_once 'vendor/autoload.php';

$filePath = 'offset.txt';
$logPath = 'log.txt';
$url = 'https://marketplace-api.emag.ro/api-3';
$limit = 50;

use Piotr\Updatestatus\File;
use Piotr\Updatestatus\DB;
use Piotr\Updatestatus\Product;
use Piotr\Updatestatus\Api;
use Piotr\Updatestatus\Log;

$file = new File($filePath);
$offset = (int) $file->getOffset();

$productA = new Product(
    new DB($config['allegro'])
);
$productM = new Product(
    new DB($config['magazyn'])
);

$api = new Api(
    $url,
    $configApi['user'],
    $configApi['pass'],
);

$log = new Log($logPath);

$countProduct = $productA->getProductCount();
$products = $productA->getProducts(
    $offset, 
    $limit
);

foreach ($products as $product) {

    $status = (int) $product['status'];
    $stock = (int) $product['stock'];

    $response = null;
    if ($status === 0 && $stock > 0) {
        $newStatus = 'aktywny';
        $response = $api->updateStatus(
            (int) $product['id'],
            1
        );
    } 
    if ($status === 1 && $stock === 0) {
        $newStatus = 'nieaktywny';
        $response = $api->updateStatus(
            (int) $product['id'],
            0
        );
    }

    if ($response !== null) {
        if ($response['resultCode'] === 200) {
            $message = 'Ustawiono status dla ean ' . 
                $product['ean'] . ' na ' . 
                $newStatus;
        } else {
            $message = 'Błąd zmiany statusu dla ean: ' . 
                $product['ean'] . ' - code ' . 
                $response['resultCode'];
        }
        $log->set($message);
    }
}

$offset += $limit;
if ($offset > $countProduct) {
    $offset = 0;
} 
$file->setOffset($offset);

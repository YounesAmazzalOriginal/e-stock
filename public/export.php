<?php
session_start();

require_once "../config/database.php";
require_once "../app/models/Stock.php";
require_once "../app/controllers/StockController.php";

require_once "../app/helpers/Permission.php";
Permission::load();

$database = new Database(
    "localhost",
    "root",
    "",
    3306,
    "stock_db",
    "utf8mb4"
);

$conn            = $database->getConnection();
$stockController = new StockController($conn);

// CSV headers

// indique au navigateur le type de contenu content-type et l'encodage
header("Content-Type: text/csv; charset=UTF-8");
// telecharger le fichier automatiquement apres visité le lien export.csv
header("Content-Disposition: attachment; filename=stock_export.csv");

// "php://output" permet de envoyer réponse a navigateur, (ne creer pas fichier au local)
$output = fopen("php://output", "w");

// Column names
fputcsv($output, ["ID", "Name", "Category", "Price", "Quantity"]);

// Product data
foreach ($stockController->index() as $product) {
    fputcsv($output, [
        $product["id"],
        $product["name"],
        $product["category"],
        $product["price"],
        $product["quantity"],
    ]);
}

fclose($output);
exit;

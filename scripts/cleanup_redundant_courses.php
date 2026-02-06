<?php
require_once __DIR__ . '/../config/db.php';

$redundantSlugs = ['mybackhurts', 'feverinadult', 'testnewname', 'rrr', 'Seizure'];

try {
    $db = getDB();
    $placeholders = implode(',', array_fill(0, count($redundantSlugs), '?'));
    $stmt = $db->prepare("DELETE FROM courses WHERE directory_name IN ($placeholders)");
    $stmt->execute($redundantSlugs);
    echo "Successfully removed " . $stmt->rowCount() . " redundant course entries.\n";

    // Check for AbdominalPainDemo
    $stmt = $db->prepare("SELECT id FROM courses WHERE directory_name = 'AbdominalPainDemo'");
    $stmt->execute();
    if (!$stmt->fetch()) {
        echo "AbdominalPainDemo directory exists but no DB entry found. Please advise if it should be registered or deleted.\n";
    }
} catch (PDOException $e) {
    echo "Error during cleanup: " . $e->getMessage() . "\n";
}

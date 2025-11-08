<?php
require_once 'config/config.php';
require_once 'config/database.php';

$db = new Database();

// Quick fix - update all categories with icons
$updates = [
    "UPDATE categories SET icon = 'laptop-code' WHERE name = 'Technology'",
    "UPDATE categories SET icon = 'heartbeat' WHERE name = 'Healthcare'",
    "UPDATE categories SET icon = 'dollar-sign' WHERE name = 'Finance'",
    "UPDATE categories SET icon = 'bullhorn' WHERE name = 'Marketing'",
    "UPDATE categories SET icon = 'chart-line' WHERE name = 'Sales'",
    "UPDATE categories SET icon = 'graduation-cap' WHERE name = 'Education'",
    "UPDATE categories SET icon = 'cogs' WHERE name = 'Engineering'",
    "UPDATE categories SET icon = 'palette' WHERE name = 'Design'",
    "UPDATE categories SET icon = 'users' WHERE name LIKE '%Human%Resource%'",
    "UPDATE categories SET icon = 'headset' WHERE name LIKE '%Customer%Service%'",
    "UPDATE categories SET icon = 'tasks' WHERE name = 'Operations'",
    "UPDATE categories SET icon = 'balance-scale' WHERE name = 'Legal'"
];

echo "<h1>Updating Category Icons...</h1>";
echo "<ul>";

foreach ($updates as $sql) {
    try {
        $db->query($sql);
        echo "<li style='color:green;'>✓ " . htmlspecialchars($sql) . "</li>";
    } catch (Exception $e) {
        echo "<li style='color:orange;'>⚠ " . htmlspecialchars($sql) . " - " . $e->getMessage() . "</li>";
    }
}

echo "</ul>";
echo "<h2 style='color:green;'>Done! Icons updated.</h2>";
echo "<p><a href='index.php' style='color:#4F46E5; font-weight:bold; font-size:18px;'>→ Go to Homepage to see the icons</a></p>";

// Show current state
echo "<h3>Current Categories:</h3>";
$cats = $db->query("SELECT id, name, icon FROM categories ORDER BY name")->fetchAll();
echo "<table border='1' cellpadding='10' style='border-collapse:collapse;'>";
echo "<tr style='background:#f0f0f0;'><th>ID</th><th>Name</th><th>Icon Code</th><th>Icon</th></tr>";
foreach ($cats as $cat) {
    $icon = $cat['icon'] ?: 'briefcase';
    echo "<tr>";
    echo "<td>{$cat['id']}</td>";
    echo "<td>{$cat['name']}</td>";
    echo "<td>{$icon}</td>";
    echo "<td style='font-size:24px;'><i class='fas fa-{$icon}'></i></td>";
    echo "</tr>";
}
echo "</table>";
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { font-family: Arial; padding: 20px; max-width: 900px; margin: 0 auto; }
h1 { color: #4F46E5; }
</style>

<?php
require_once 'config/config.php';
require_once 'config/database.php';

echo "<h1>Category Icons Setup</h1>";
echo "<p>Adding/updating category icons...</p>";

$db = new Database();

// Categories with proper Font Awesome icons
$categories_data = [
    ['name' => 'Technology', 'description' => 'Software, IT, and tech-related positions', 'icon' => 'laptop-code'],
    ['name' => 'Healthcare', 'description' => 'Medical and healthcare professionals', 'icon' => 'heartbeat'],
    ['name' => 'Finance', 'description' => 'Banking, accounting, and financial services', 'icon' => 'dollar-sign'],
    ['name' => 'Marketing', 'description' => 'Marketing, advertising, and communications', 'icon' => 'bullhorn'],
    ['name' => 'Sales', 'description' => 'Sales and business development roles', 'icon' => 'chart-line'],
    ['name' => 'Education', 'description' => 'Teaching and education positions', 'icon' => 'graduation-cap'],
    ['name' => 'Engineering', 'description' => 'Engineering and technical roles', 'icon' => 'cogs'],
    ['name' => 'Design', 'description' => 'Creative and design positions', 'icon' => 'palette'],
    ['name' => 'Human Resources', 'description' => 'HR and recruitment positions', 'icon' => 'users'],
    ['name' => 'Customer Service', 'description' => 'Support and service roles', 'icon' => 'headset'],
    ['name' => 'Operations', 'description' => 'Operations and logistics', 'icon' => 'tasks'],
    ['name' => 'Legal', 'description' => 'Legal and compliance roles', 'icon' => 'balance-scale']
];

echo "<h2>Processing Categories:</h2>";
echo "<ul style='list-style: none; padding-left: 20px;'>";

foreach ($categories_data as $cat) {
    try {
        // Check if category exists
        $existing = $db->query(
            "SELECT id FROM categories WHERE name = ?",
            [$cat['name']]
        )->fetch();
        
        if ($existing) {
            // Update existing category
            $db->query(
                "UPDATE categories SET icon = ?, description = ? WHERE name = ?",
                [$cat['icon'], $cat['description'], $cat['name']]
            );
            echo "<li style='color: blue;'>✓ Updated: <strong>{$cat['name']}</strong> - Icon: <i class='fas fa-{$cat['icon']}'></i> {$cat['icon']}</li>";
        } else {
            // Insert new category
            $db->query(
                "INSERT INTO categories (name, description, icon) VALUES (?, ?, ?)",
                [$cat['name'], $cat['description'], $cat['icon']]
            );
            echo "<li style='color: green;'>✓ Created: <strong>{$cat['name']}</strong> - Icon: <i class='fas fa-{$cat['icon']}'></i> {$cat['icon']}</li>";
        }
    } catch (Exception $e) {
        echo "<li style='color: red;'>✗ Error with <strong>{$cat['name']}</strong>: " . $e->getMessage() . "</li>";
    }
}

echo "</ul>";

// Show all categories
echo "<h2>All Categories in Database:</h2>";
$all_categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

if (empty($all_categories)) {
    echo "<p style='color: red;'>No categories found in database!</p>";
} else {
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%; max-width: 800px;'>";
    echo "<tr style='background: #f0f0f0;'>
            <th>ID</th>
            <th>Name</th>
            <th>Icon Code</th>
            <th>Icon Preview</th>
            <th>Description</th>
          </tr>";
    
    foreach ($all_categories as $cat) {
        $icon = !empty($cat['icon']) ? $cat['icon'] : 'briefcase';
        $icon_status = !empty($cat['icon']) ? '✓' : '⚠️ (using default)';
        
        echo "<tr>";
        echo "<td>{$cat['id']}</td>";
        echo "<td><strong>{$cat['name']}</strong></td>";
        echo "<td>{$icon}</td>";
        echo "<td style='text-align: center; font-size: 24px;'><i class='fas fa-{$icon}'></i> {$icon_status}</td>";
        echo "<td>" . ($cat['description'] ?: '<em>No description</em>') . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
}

echo "<h2 style='color: green;'>✓ Setup Complete!</h2>";
echo "<p><a href='index.php'>← Go to Homepage</a> to see the category icons.</p>";
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    body {
        font-family: Arial, sans-serif;
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        background: #f5f5f5;
    }
    h1 {
        color: #4F46E5;
        border-bottom: 3px solid #4F46E5;
        padding-bottom: 10px;
    }
    h2 {
        color: #333;
        margin-top: 30px;
    }
    a {
        color: #4F46E5;
        text-decoration: none;
        font-weight: bold;
    }
    a:hover {
        text-decoration: underline;
    }
    table {
        background: white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
</style>

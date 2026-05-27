<?php
// Quick fix script for product_crud.php array issues
echo "Fixing product_crud.php array handling issues...\n";

$file_path = 'admin/product_crud.php';
$backup_path = 'admin/product_crud_original_backup.php';

// Create backup
if (file_exists($file_path)) {
    copy($file_path, $backup_path);
    echo "✅ Backup created: $backup_path\n";
}

// Read the file content
$content = file_get_contents($file_path);

// Fix the array issues
$fixes = [
    // Fix first occurrence (line 19-20)
    "    \$sizes = implode(',', \$_POST['sizes']);\n    \$colours = implode(',', \$_POST['colours']);" => 
    "    // Handle sizes - make optional for sarees\n    \$sizes = '';\n    if (isset(\$_POST['sizes']) && is_array(\$_POST['sizes']) && !empty(\$_POST['sizes'])) {\n        \$sizes = implode(',', \$_POST['sizes']);\n    }\n    \n    // Handle colours\n    \$colours = '';\n    if (isset(\$_POST['colours']) && is_array(\$_POST['colours']) && !empty(\$_POST['colours'])) {\n        \$colours = implode(',', \$_POST['colours']);\n    }",
    
    // Fix second occurrence (line 63-64)
    "    \$sizes = implode(',', \$_POST['sizes']);\n    \$colours = implode(',', \$_POST['colours']);" => 
    "    // Handle sizes - make optional for sarees\n    \$sizes = '';\n    if (isset(\$_POST['sizes']) && is_array(\$_POST['sizes']) && !empty(\$_POST['sizes'])) {\n        \$sizes = implode(',', \$_POST['sizes']);\n    }\n    \n    // Handle colours\n    \$colours = '';\n    if (isset(\$_POST['colours']) && is_array(\$_POST['colours']) && !empty(\$_POST['colours'])) {\n        \$colours = implode(',', \$_POST['colours']);\n    }"
];

$fixed = false;
foreach ($fixes as $search => $replace) {
    if (strpos($content, $search) !== false) {
        $content = str_replace($search, $replace, $content);
        $fixed = true;
        echo "✅ Fixed array handling issue\n";
        break; // Only fix the first occurrence to avoid double replacement
    }
}

if ($fixed) {
    // Write the fixed content back
    file_put_contents($file_path, $content);
    echo "✅ File fixed successfully!\n";
    echo "✅ Original backed up to: $backup_path\n";
    echo "\n🎯 The errors should now be resolved!\n";
    echo "📝 Sizes are now optional for sarees and other products.\n";
} else {
    echo "❌ No issues found to fix, or file already fixed.\n";
}

echo "\n🔗 You can now access: http://localhost/Ecommerce-Clothing-Website-master1/admin/product_crud.php\n";
?>

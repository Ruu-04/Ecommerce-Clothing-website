<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('db.php');

// Configuration for data generation
$START_DATE = '2024-01-01';
$END_DATE = date('Y-m-d');
$TOTAL_USERS = 50;
$TOTAL_PRODUCTS = 30;

echo "<h2>🚀 ClothGPT Fake Sales Data Generator</h2>";
echo "<p>Generating sales data from {$START_DATE} to {$END_DATE}</p>";

// Function to generate random date between two dates
function randomDate($start_date, $end_date) {
    $min = strtotime($start_date);
    $max = strtotime($end_date);
    $val = rand($min, $max);
    return date('Y-m-d H:i:s', $val);
}

// Function to generate realistic seasonal sales patterns
function getSeasonalMultiplier($date) {
    $month = date('n', strtotime($date));
    
    // Higher sales during festival seasons and holidays
    $seasonal_multipliers = [
        1 => 1.2, // January - New Year sales
        2 => 0.8, // February - Low season
        3 => 1.1, // March - Spring season
        4 => 1.3, // April - Wedding season
        5 => 0.9, // May - Average
        6 => 0.7, // June - Summer low
        7 => 0.8, // July - Monsoon
        8 => 1.0, // August - Average
        9 => 1.2, // September - Festive season
        10 => 1.5, // October - Diwali season
        11 => 1.4, // November - Wedding season
        12 => 1.3  // December - Year end sales
    ];
    
    return $seasonal_multipliers[$month];
}

// Clear existing fake data (optional - comment out if you want to keep existing data)
echo "<h3>🧹 Clearing existing fake data...</h3>";
mysqli_query($conn, "DELETE FROM payments WHERE order_id IN (SELECT id FROM orders WHERE order_date >= '$START_DATE')");
mysqli_query($conn, "DELETE FROM orders WHERE order_date >= '$START_DATE'");
echo "✅ Existing data cleared<br>";

// Step 1: Generate Users
echo "<h3>👥 Generating Users...</h3>";
$user_names = [
    'Priya Sharma', 'Anita Singh', 'Kavita Patel', 'Sunita Gupta', 'Meera Joshi',
    'Pooja Agarwal', 'Ritu Verma', 'Sonia Mehta', 'Deepika Rao', 'Neha Kumar',
    'Shreya Reddy', 'Aarti Saxena', 'Manisha Tiwari', 'Divya Pandey', 'Geeta Mishra',
    'Rashmi Sinha', 'Jyoti Nair', 'Swati Jain', 'Preeti Goyal', 'Madhuri Das',
    'Smita Shah', 'Rekha Bhatt', 'Vandana Roy', 'Seema Ghosh', 'Usha Iyer',
    'Archana Pillai', 'Nisha Kapoor', 'Maya Chandra', 'Lata Srivastava', 'Sudha Yadav',
    'Kiran Malhotra', 'Sapna Bansal', 'Radha Chopra', 'Anjali Khanna', 'Vaishali Arora',
    'Shilpa Bose', 'Manju Devi', 'Lalita Prasad', 'Kamala Dutta', 'Bharti Mathur',
    'Sushma Awasthi', 'Vineeta Kulkarni', 'Sarita Dubey', 'Pushpa Thakur', 'Leela Bajaj',
    'Bina Goel', 'Hema Rathi', 'Indira Ganguly', 'Jayanti Paul', 'Kalpana Modi'
];

$domains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'rediffmail.com', 'outlook.com'];

for ($i = 1; $i <= $TOTAL_USERS; $i++) {
    $name = $user_names[$i-1];
    $username = strtolower(str_replace(' ', '', $name)) . rand(10, 99);
    $email = $username . '@' . $domains[array_rand($domains)];
    $password = password_hash('user123', PASSWORD_DEFAULT);
    $created_date = randomDate('2023-06-01', $START_DATE);
    
    $query = "INSERT INTO users (username, email, password, created_at) VALUES 
              ('$username', '$email', '$password', '$created_date')";
    
    if (mysqli_query($conn, $query)) {
        echo "✅ User {$i}: {$name} ({$email})<br>";
    } else {
        // Skip if user already exists
        echo "⚠️ User {$i}: {$name} (already exists)<br>";
    }
}

// Step 2: Generate Products
echo "<h3>🛍️ Generating Products...</h3>";
$product_data = [
    // Traditional Category
    ['Traditional Red Saree', 'Beautiful traditional red saree with golden border', 'Traditional', 2500, 'Free Size', 'Red,Maroon,Crimson', 'img/products/saree-1.jpg'],
    ['Blue Salwar Kameez', 'Elegant blue salwar kameez with embroidery', 'Traditional', 1800, 'S,M,L,XL', 'Blue,Navy,Sky Blue', 'img/products/salwar-1.jpg'],
    ['Green Lehenga', 'Stunning green lehenga for wedding occasions', 'Traditional', 4500, 'S,M,L,XL', 'Green,Emerald,Mint', 'img/products/lehenga-1.jpg'],
    ['Yellow Kurta', 'Comfortable yellow kurta for daily wear', 'Traditional', 1200, 'S,M,L,XL,XXL', 'Yellow,Golden,Cream', 'img/products/kurta-1.jpg'],
    ['Pink Anarkali', 'Graceful pink anarkali suit', 'Traditional', 2200, 'S,M,L,XL', 'Pink,Rose,Blush', 'img/products/anarkali-1.jpg'],
    
    // Party Category
    ['Black Party Dress', 'Elegant black dress perfect for parties', 'Party', 2800, 'S,M,L,XL', 'Black,Charcoal,Jet Black', 'img/products/party-dress-1.jpg'],
    ['Red Cocktail Gown', 'Stunning red gown for cocktail parties', 'Party', 3500, 'S,M,L,XL', 'Red,Wine,Cherry', 'img/products/gown-1.jpg'],
    ['Silver Evening Dress', 'Shimmering silver dress for evening events', 'Party', 4200, 'S,M,L', 'Silver,Platinum,Grey', 'img/products/evening-1.jpg'],
    ['Gold Sequin Top', 'Glamorous gold sequin top', 'Party', 1500, 'S,M,L,XL', 'Gold,Bronze,Copper', 'img/products/sequin-1.jpg'],
    ['Purple Party Saree', 'Chic purple saree for party occasions', 'Party', 3200, 'Free Size', 'Purple,Violet,Lavender', 'img/products/party-saree-1.jpg'],
    
    // Travel Category
    ['Comfortable Jeans', 'Stretchable jeans perfect for travel', 'Travel', 1600, 'S,M,L,XL,XXL', 'Blue,Black,Grey', 'img/products/jeans-1.jpg'],
    ['Cotton T-Shirt', 'Soft cotton t-shirt for casual wear', 'Travel', 800, 'S,M,L,XL,XXL', 'White,Black,Pink,Blue', 'img/products/tshirt-1.jpg'],
    ['Denim Jacket', 'Stylish denim jacket for layering', 'Travel', 2200, 'S,M,L,XL', 'Blue,Black,Light Blue', 'img/products/jacket-1.jpg'],
    ['Casual Kurti', 'Light and comfortable kurti', 'Travel', 1400, 'S,M,L,XL,XXL', 'White,Pink,Blue,Green', 'img/products/kurti-1.jpg'],
    ['Travel Dress', 'Wrinkle-free dress ideal for travel', 'Travel', 1800, 'S,M,L,XL', 'Black,Navy,Olive', 'img/products/travel-dress-1.jpg'],
    
    // Additional products for variety
    ['Floral Maxi Dress', 'Beautiful floral print maxi dress', 'Party', 2100, 'S,M,L,XL', 'Floral,Multi', 'img/products/maxi-1.jpg'],
    ['Office Blazer', 'Professional blazer for work', 'Travel', 2800, 'S,M,L,XL', 'Black,Navy,Grey', 'img/products/blazer-1.jpg'],
    ['Ethnic Palazzo', 'Comfortable palazzo with ethnic prints', 'Traditional', 1300, 'S,M,L,XL,XXL', 'Print,Multi', 'img/products/palazzo-1.jpg'],
    ['Crop Top', 'Trendy crop top for young women', 'Party', 900, 'S,M,L,XL', 'Pink,Black,White', 'img/products/crop-1.jpg'],
    ['Long Cardigan', 'Cozy long cardigan for layering', 'Travel', 1900, 'S,M,L,XL', 'Beige,Brown,Grey', 'img/products/cardigan-1.jpg'],
    ['Designer Blouse', 'Elegant designer blouse', 'Traditional', 1600, 'S,M,L,XL', 'Gold,Silver,Red', 'img/products/blouse-1.jpg'],
    ['Jumpsuit', 'Fashionable jumpsuit for occasions', 'Party', 2400, 'S,M,L,XL', 'Black,Navy,Maroon', 'img/products/jumpsuit-1.jpg'],
    ['Yoga Pants', 'Comfortable yoga pants', 'Travel', 1100, 'S,M,L,XL,XXL', 'Black,Grey,Navy', 'img/products/yoga-1.jpg'],
    ['Festive Dupatta', 'Beautiful dupatta for festivals', 'Traditional', 800, 'Free Size', 'Red,Gold,Pink', 'img/products/dupatta-1.jpg'],
    ['Peplum Top', 'Stylish peplum top', 'Party', 1300, 'S,M,L,XL', 'Pink,Black,White', 'img/products/peplum-1.jpg'],
    ['Hoodie', 'Comfortable hoodie for casual wear', 'Travel', 1500, 'S,M,L,XL,XXL', 'Black,Grey,Pink', 'img/products/hoodie-1.jpg'],
    ['Sharara Suit', 'Traditional sharara suit', 'Traditional', 3200, 'S,M,L,XL', 'Pink,Blue,Green', 'img/products/sharara-1.jpg'],
    ['Off-Shoulder Dress', 'Trendy off-shoulder dress', 'Party', 2000, 'S,M,L,XL', 'Red,Black,Blue', 'img/products/off-shoulder-1.jpg'],
    ['Cargo Pants', 'Practical cargo pants for travel', 'Travel', 1700, 'S,M,L,XL,XXL', 'Khaki,Black,Olive', 'img/products/cargo-1.jpg'],
    ['Wedding Lehenga', 'Luxurious wedding lehenga', 'Traditional', 8500, 'S,M,L,XL', 'Red,Pink,Gold', 'img/products/wedding-lehenga-1.jpg']
];

for ($i = 0; $i < $TOTAL_PRODUCTS && $i < count($product_data); $i++) {
    $data = $product_data[$i];
    $query = "INSERT INTO products (title, description, category, price, sizes, colours, image, created_at) VALUES 
              ('{$data[0]}', '{$data[1]}', '{$data[2]}', {$data[3]}, '{$data[4]}', '{$data[5]}', '{$data[6]}', '" . randomDate('2023-01-01', $START_DATE) . "')";
    
    if (mysqli_query($conn, $query)) {
        echo "✅ Product " . ($i+1) . ": {$data[0]} (₹{$data[3]})<br>";
    } else {
        echo "⚠️ Product " . ($i+1) . ": {$data[0]} (already exists)<br>";
    }
}

// Step 3: Generate Sales Data
echo "<h3>📊 Generating Sales Data...</h3>";

$payment_methods = ['GPay', 'Paytm', 'Card', 'COD'];
$sizes = ['S', 'M', 'L', 'XL', 'XXL', 'Free Size'];
$colors = ['Red', 'Blue', 'Black', 'Pink', 'Green', 'Yellow', 'White', 'Purple', 'Gold', 'Silver'];

// Get actual user and product IDs from database
$users_result = mysqli_query($conn, "SELECT id FROM users ORDER BY id");
$user_ids = [];
while ($row = mysqli_fetch_assoc($users_result)) {
    $user_ids[] = $row['id'];
}

$products_result = mysqli_query($conn, "SELECT id, price FROM products ORDER BY id");
$product_data = [];
while ($row = mysqli_fetch_assoc($products_result)) {
    $product_data[] = ['id' => $row['id'], 'price' => $row['price']];
}

$total_orders = 0;
$total_revenue = 0;

// Generate orders for each day
$current_date = $START_DATE;
while (strtotime($current_date) <= strtotime($END_DATE)) {
    $seasonal_multiplier = getSeasonalMultiplier($current_date);
    
    // Determine day of week effect (weekends have higher sales)
    $day_of_week = date('N', strtotime($current_date));
    $weekend_multiplier = ($day_of_week >= 6) ? 1.3 : 1.0;
    
    // Base orders per day (3-8) adjusted by seasonal and weekend factors
    $base_orders = rand(3, 8);
    $daily_orders = round($base_orders * $seasonal_multiplier * $weekend_multiplier);
    
    for ($order = 0; $order < $daily_orders; $order++) {
        // Random user and product
        $user_id = $user_ids[array_rand($user_ids)];
        $product = $product_data[array_rand($product_data)];
        $product_id = $product['id'];
        $product_price = $product['price'];
        
        // Random order details
        $quantity = rand(1, 3);
        $size = $sizes[array_rand($sizes)];
        $color = $colors[array_rand($colors)];
        $order_price = $product_price * $quantity;
        
        // Add some discount variation (0-20% discount randomly)
        $discount_factor = rand(80, 100) / 100;
        $final_price = round($order_price * $discount_factor, 2);
        
        // Random time within the day
        $hour = rand(9, 23);
        $minute = rand(0, 59);
        $second = rand(0, 59);
        $order_datetime = "$current_date $hour:$minute:$second";
        
        // Insert order
        $order_query = "INSERT INTO orders (user_id, product_id, size, colour, quantity, price, order_date) 
                       VALUES ($user_id, $product_id, '$size', '$color', $quantity, $final_price, '$order_datetime')";
        
        if (mysqli_query($conn, $order_query)) {
            $order_id = mysqli_insert_id($conn);
            
            // Generate payment record
            $payment_method = $payment_methods[array_rand($payment_methods)];
            $payment_status = (rand(1, 100) <= 95) ? 'Success' : 'Failed'; // 95% success rate
            $fake_pin = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
            
            $payment_query = "INSERT INTO payments (order_id, payment_method, amount, payment_status, payment_date, fake_pin) 
                             VALUES ($order_id, '$payment_method', $final_price, '$payment_status', '$order_datetime', '$fake_pin')";
            
            mysqli_query($conn, $payment_query);
            
            if ($payment_status == 'Success') {
                $total_revenue += $final_price;
            }
            $total_orders++;
        }
    }
    
    // Move to next day
    $current_date = date('Y-m-d', strtotime($current_date . ' +1 day'));
}

echo "<h3>✅ Data Generation Complete!</h3>";
echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 8px; margin: 20px 0;'>";
echo "<h4>📈 Summary Statistics:</h4>";
echo "<ul>";
echo "<li><strong>Total Users:</strong> " . count($user_ids) . "</li>";
echo "<li><strong>Total Products:</strong> " . count($product_data) . "</li>";
echo "<li><strong>Total Orders Generated:</strong> $total_orders</li>";
echo "<li><strong>Total Revenue:</strong> ₹" . number_format($total_revenue, 2) . "</li>";
echo "<li><strong>Average Order Value:</strong> ₹" . number_format($total_revenue / $total_orders, 2) . "</li>";
echo "<li><strong>Date Range:</strong> $START_DATE to $END_DATE</li>";
echo "</ul>";
echo "</div>";

// Generate some analytics queries
echo "<h3>🔍 Sample Analytics:</h3>";

// Monthly sales
echo "<h4>Monthly Sales (2024):</h4>";
$monthly_query = "SELECT DATE_FORMAT(order_date, '%Y-%m') as month, 
                         COUNT(*) as orders, 
                         SUM(price) as revenue 
                  FROM orders 
                  WHERE order_date >= '$START_DATE' 
                  GROUP BY DATE_FORMAT(order_date, '%Y-%m') 
                  ORDER BY month";

$monthly_result = mysqli_query($conn, $monthly_query);
echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
echo "<tr style='background: #f0f0f0;'><th>Month</th><th>Orders</th><th>Revenue</th></tr>";
while ($row = mysqli_fetch_assoc($monthly_result)) {
    echo "<tr>";
    echo "<td>{$row['month']}</td>";
    echo "<td>{$row['orders']}</td>";
    echo "<td>₹" . number_format($row['revenue'], 2) . "</td>";
    echo "</tr>";
}
echo "</table>";

// Top selling categories
echo "<h4>Top Selling Categories:</h4>";
$category_query = "SELECT p.category, 
                          COUNT(o.id) as orders, 
                          SUM(o.price) as revenue 
                   FROM orders o 
                   JOIN products p ON o.product_id = p.id 
                   WHERE o.order_date >= '$START_DATE' 
                   GROUP BY p.category 
                   ORDER BY revenue DESC";

$category_result = mysqli_query($conn, $category_query);
echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
echo "<tr style='background: #f0f0f0;'><th>Category</th><th>Orders</th><th>Revenue</th></tr>";
while ($row = mysqli_fetch_assoc($category_result)) {
    echo "<tr>";
    echo "<td>{$row['category']}</td>";
    echo "<td>{$row['orders']}</td>";
    echo "<td>₹" . number_format($row['revenue'], 2) . "</td>";
    echo "</tr>";
}
echo "</table>";

// Payment method distribution
echo "<h4>Payment Method Distribution:</h4>";
$payment_query = "SELECT payment_method, 
                         COUNT(*) as transactions, 
                         SUM(amount) as total_amount 
                  FROM payments 
                  WHERE payment_date >= '$START_DATE' AND payment_status = 'Success'
                  GROUP BY payment_method 
                  ORDER BY total_amount DESC";

$payment_result = mysqli_query($conn, $payment_query);
echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
echo "<tr style='background: #f0f0f0;'><th>Payment Method</th><th>Transactions</th><th>Amount</th></tr>";
while ($row = mysqli_fetch_assoc($payment_result)) {
    echo "<tr>";
    echo "<td>{$row['payment_method']}</td>";
    echo "<td>{$row['transactions']}</td>";
    echo "<td>₹" . number_format($row['total_amount'], 2) . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<div style='background: #fff3cd; padding: 15px; border-radius: 8px; margin: 20px 0;'>";
echo "<h4>🎯 Next Steps:</h4>";
echo "<ul>";
echo "<li>✅ Your database now has realistic sales data for the past year</li>";
echo "<li>📊 You can build analytics dashboards using this data</li>";
echo "<li>📈 Create charts showing monthly trends, category performance, etc.</li>";
echo "<li>💡 Use this data to test reporting features and business intelligence</li>";
echo "</ul>";
echo "</div>";

mysqli_close($conn);
?>
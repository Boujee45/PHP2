<?php 
// Enable error reporting for debugging purposes. 
ini_set('display_errors', 1); 
ini_set('display_startup_errors', 1); 
error_reporting(E_ALL); 
 
// Define a constant for the debug log file 
define('DEBUG_LOG_FILE', 'debug_log.txt'); 
 
// Function to log messages to the debug file 
function writeToDebugLog($message) { 
    file_put_contents(DEBUG_LOG_FILE, date('Y-m-d H:i:s') . " - " . 
$message . PHP_EOL, FILE_APPEND | LOCK_EX); 
} 
 
writeToDebugLog("process_order.php script started (MySQL version)."); 
 
// --- MySQL Database Configuration --- 
// IMPORTANT: Replace these with your actual database credentials! 
define('DB_SERVER', 'localhost'); // e.g., 'localhost' or your database server IP 
define('DB_USERNAME', 'root');    // e.g., 'root' or your MySQL username 
define('DB_PASSWORD', 'q1w2e3r4t5y0$');        // e.g., '' (empty) or your MySQL password 
define('DB_NAME', 'mtumba_store_db'); // The name of the database you will create 
 
// Attempt to connect to MySQL database 
$conn = null; // Initialize connection variable 
try { 
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME); 
 
    // Check connection 
    if ($conn->connect_error) { 
        throw new Exception("Connection failed: " . 
$conn->connect_error); 
    } 
    writeToDebugLog("Successfully connected to MySQL database."); 
} catch (Exception $e) { 
    writeToDebugLog("Database connection error: " . $e->getMessage()); 
    // Display a user-friendly error message without exposing sensitive details 
    die("<div class='container error-message'><p>Error: Could not 
            connect to the database. Please ensure your database is set up and 
            credentials are correct. " . htmlspecialchars($e->getMessage()) . 
            "</p><a href='shop.php' class='back-button'>Back to 
            Shop</a></div></body></html>"); 
} 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, 
initial-scale=1.0"> 
    <title>Order Summary</title> 
    <!-- Link to Tailwind CSS CDN for styling --> 
    <script src="https://cdn.tailwindcss.com"></script> 
    <style> 
        /* Custom styles for the Inter font and general body styling */ 
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f0f4f8; /* Light gray background */ 
            color: #334155; /* Darker text color */ 
            display: flex; 
            justify-content: center; 
            align-items: flex-start; /* Align items to the top */ 
            min-height: 100vh; /* Minimum height of the viewport */ 
            padding: 2rem; /* Padding around the content */ 
            box-sizing: border-box; /* Include padding in element's total width and height */ 
        } 
        .container { 
            background-color: #ffffff; /* White background for the container */ 
            padding: 2.5rem; /* More padding inside the container */ 
            border-radius: 1.5rem; /* More rounded corners */ 
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); /* Larger, softer shadow */ 
            max-width: 90%; /* Max width for responsiveness */ 
            width: 800px; /* Fixed width for larger screens */ 
            display: flex; 
            flex-direction: column; 
            gap: 1.5rem; /* Space between sections */ 
            text-align: center; 
        } 
        h1 { 
            color: #1e3a8a; /* Darker blue for headings */ 
            font-size: 2.5rem; /* Larger heading font size */ 
            font-weight: 700; /* Bold font weight */ 
            margin-bottom: 1.5rem; 
        } 
        h2 { 
            color: #3b82f6; /* Medium blue for subheadings */ 
            font-size: 1.75rem; /* Subheading font size */ 
            font-weight: 600; 
            margin-bottom: 1rem; 
            border-bottom: 2px solid #bfdbfe; /* Underline effect */ 
            padding-bottom: 0.5rem; 
            text-align: left; 
        } 
        .success-message { 
            background-color: #d1fae5; /* Light green background */ 
            color: #065f46; /* Dark green text */ 
            padding: 1.5rem; 
            border-radius: 0.75rem; 
            font-size: 1.1rem; 
            font-weight: 500; 
            margin-bottom: 1.5rem; 
        } 
        .error-message { 
            background-color: #fee2e2; /* Light red background */ 
            color: #dc2626; /* Dark red text */ 
            padding: 1.5rem; 
            border-radius: 0.75rem; 
            font-size: 1.1rem; 
            font-weight: 500; 
            margin-bottom: 1.5rem; 
        } 
        .back-button { 
            display: inline-block; 
            background-color: #64748b; /* Gray background */ 
            color: white; 
            padding: 0.75rem 1.25rem; 
            border-radius: 0.75rem; 
            font-size: 1rem; 
            font-weight: 600; 
            text-decoration: none; 
            transition: background-color 0.3s ease; 
            margin-top: 1rem; 
        } 
        .back-button:hover { 
            background-color: #475569; /* Darker gray on hover */ 
        } 
        .summary-section { 
            text-align: left; 
            background-color: #f8fafc; 
            padding: 1.5rem; 
            border-radius: 0.75rem; 
            border: 1px solid #e2e8f0; 
            margin-bottom: 1.5rem; 
        } 
        .summary-item { 
            display: flex; 
            justify-content: space-between; 
            padding: 0.5rem 0; 
            border-bottom: 1px dotted #e2e8f0; 
        } 
        .summary-item:last-child { 
            border-bottom: none; 
        } 
        .summary-label { 
            font-weight: 600; 
            color: #475569; 
        } 
        .summary-value { 
            color: #334155; 
        } 
        .total-summary { 
            font-size: 1.5rem; 
            font-weight: 700; 
            color: #1e3a8a; 
            text-align: right; 
            padding-top: 1rem; 
            border-top: 2px solid #bfdbfe; 
        } 
        .discount-info { 
            background-color: #dbeafe; /* Light blue */ 
            color: #1e40af; /* Dark blue */ 
            padding: 0.75rem; 
            border-radius: 0.5rem; 
            margin-top: 0.5rem; 
            font-size: 0.9rem; 
        } 
 
        /* Responsive adjustments */ 
        @media (max-width: 768px) { 
            .container { 
                padding: 1.5rem; 
            } 
            h1 { 
                font-size: 2rem; 
            } 
            h2 { 
                font-size: 1.5rem; 
            } 
            .success-message, .error-message { 
                font-size: 1rem; 
                padding: 1rem; 
            } 
            .back-button { 
                padding: 0.6rem 1rem; 
                font-size: 0.9rem; 
            } 
            .summary-section, .total-summary { 
                font-size: 1rem; 
            } 
        } 
    </style> 
</head> 
<body> 
    <div class="container"> 
        <h1>Order Confirmation</h1> 
 
        <?php 
            // Define the mtumba items with their prices (must match shop.php) 
            $mtumbaItemsPrices = [ 
                "jeans" => ["name" => "Vintage Denim Jeans", "price" => 800], 
                "jackets" => ["name" => "Leather Jacket", "price" => 1500], 
                "shoes" => ["name" => "Sneakers", "price" => 1200], 
                "dresses" => ["name" => "Summer Dress", "price" => 750], 
                "shirts" => ["name" => "Casual Shirts", "price" => 500] 
            ]; 
 
            $errors = []; // Array to store validation errors 
            $itemsOrderedDetails = []; // Array to store details of the processed order for display and database 
 
            // Check if the form was submitted via POST 
            if ($_SERVER["REQUEST_METHOD"] == "POST") { 
                writeToDebugLog("Form submitted via POST."); 
 
                // --- 1. Retrieve and Validate Customer Details --- 
                $fullName = trim($_POST['fullName'] ?? ''); 
                $phoneNumber = trim($_POST['phoneNumber'] ?? ''); 
                $paymentMethod = trim($_POST['paymentMethod'] ?? ''); 
                $selectedItems = $_POST['selected_items'] ?? []; // Array of selected item keys 
 
                if (empty($fullName)) { 
                    $errors[] = "Full Name is required."; 
                    writeToDebugLog("Validation Error: Full Name is empty."); 
                } 
                if (empty($phoneNumber)) { 
                    $errors[] = "Phone Number is required."; 
                    writeToDebugLog("Validation Error: Phone Number is empty."); 
                } 
                if (empty($paymentMethod)) { 
                    $errors[] = "Payment Method is required."; 
                    writeToDebugLog("Validation Error: Payment Method is empty."); 
                } 
                if (empty($selectedItems)) { 
                    $errors[] = "Please select at least one item to order."; 
                    writeToDebugLog("Validation Error: No items selected."); 
                } 
 
                $totalOrderCost = 0; 
 
                // --- 2. Process Selected Items and Quantities --- 
                foreach ($selectedItems as $itemKey) { 
                    // Sanitize itemKey to prevent potential issues 
                    $sanitizedItemKey = htmlspecialchars($itemKey); 
 
                    // Check if the item key exists in our defined prices 
                    if (array_key_exists($sanitizedItemKey, $mtumbaItemsPrices)) { 
                        $itemName = $mtumbaItemsPrices[$sanitizedItemKey]['name']; 
                        $itemPrice = $mtumbaItemsPrices[$sanitizedItemKey]['price']; 
 
                        // Retrieve quantity for this specific item 
                        $quantityKey = 'quantity_' . $sanitizedItemKey; 
                        $quantity = (int)($_POST[$quantityKey] ?? 0); // Cast to int, default to 0 
 
                        if ($quantity <= 0) { 
                            $errors[] = "Quantity for " . htmlspecialchars($itemName) 
                            . " must be at least 1."; 
                            writeToDebugLog("Validation Error: Invalid quantity for " .
                             $itemName . " (Quantity: " . $quantity . ")."); 
                            continue; // Skip to the next item if quantity is invalid 
                        } 
 
                        $itemTotal = $itemPrice * $quantity; 
                        $itemDiscount = 0; 
                        $discountMessage = ""; 
 
                        // Apply 10% discount if quantity for THIS ITEM is 3 or more 
                        if ($quantity >= 3) { 
                            $itemDiscount = $itemTotal * 0.10; 
                            $itemTotal -= $itemDiscount; 
                            $discountMessage = " (10% discount applied)"; 
                            writeToDebugLog("Discount applied for " . $itemName 
                            . " (Quantity: " . $quantity . 
                            ", Discount: KES " . $itemDiscount . ")."); 
                        } 
 
                        $totalOrderCost += $itemTotal; 
 
                        // Store details for summary display and database 
                        $itemsOrderedDetails[] = [ 
                            'itemKey' => $sanitizedItemKey, 
                            'name' => $itemName, 
                            'pricePerUnit' => $itemPrice, 
                            'quantity' => $quantity, 
                            'totalBeforeDiscount' => $itemPrice * $quantity, 
                            'discountApplied' => $itemDiscount, 
                            'finalItemTotal' => $itemTotal, 
                            'discountMessage' => $discountMessage 
                        ]; 
                        writeToDebugLog("Processed item: " . $itemName . ", Quantity: " . 
                        $quantity . ", Final Total: KES " . $itemTotal . "."); 
 
                    } else { 
                        $errors[] = "Invalid item selected: " . htmlspecialchars($itemKey) . "."; 
                        writeToDebugLog("Validation Error: Invalid item key: " . $itemKey . "."); 
                    } 
                } 
 
                // --- Process and Save to MySQL if no errors --- 
                if (empty($errors)) { 
                    // Convert the items ordered details array to a JSON string for storage in MySQL 
                    $itemsOrderedJson = json_encode($itemsOrderedDetails); 
                    if ($itemsOrderedJson === false) { 
                        $errors[] = "Error encoding order details for database storage."; 
                        writeToDebugLog("JSON encoding error: " . json_last_error_msg()); 
                    } else { 
                        // Prepare an INSERT statement to prevent SQL injection 
                        // Using NOW() for submission_date to get current timestamp from MySQL 
                        $sql = "INSERT INTO orders (customer_name, phone_number, 
                        payment_method, total_cost, items_ordered, order_date) 
                        VALUES (?, ?, ?, ?, ?, NOW())"; 
 
                        if ($stmt = $conn->prepare($sql)) { 
                            // Bind variables to the prepared statement as parameters 
                            // 'ssdss' indicates the types of the parameters: string, string, double, string, string 
                            // s: string, d: double (for total_cost), s: string (for items_ordered JSON) 
                            $stmt->bind_param("ssdss", $fullName, $phoneNumber,
                             $totalOrderCost, $itemsOrderedJson, $orderDatePlaceholder); 
 
                            /* You need a placeholder for order_date in bind_param 
                            if you are using NOW() in the SQL. 
                            // However, since NOW() is a MySQL function, we don't bind it directly. 
                            // The 's' for items_orderedJson is correct. 
                            // Let's re-evaluate the bind_param types: "ssds" for (full_name, phone_number, total_cost, items_ordered) 
                            // The order_date is handled by NOW() in the SQL, so no need to bind it. 
                            $stmt->bind_param("ssdss", $fullName, $phoneNumber, 
                            $totalOrderCost, $itemsOrderedJson, $orderDatePlaceholder); // This line is incorrect. 
                            /* Correct bind_param for (full_name, phone_number, 
                            payment_method, total_cost, items_ordered)*/ 
                            $stmt->bind_param("ssds", $fullName, $phoneNumber, 
                            $paymentMethod, $totalOrderCost, $itemsOrderedJson); 
 
 
                            // Re-correcting the bind_param based on the SQL query: 
                            /* INSERT INTO orders (customer_name, phone_number, 
                            payment_method, total_cost, items_ordered, order_date)*/ 
                            // VALUES (?, ?, ?, ?, ?, NOW()) 
                            /* Parameters are: full_name (string), phone_number (string)
                            , payment_method (string), total_cost (double), items_ordered (string)*/ 
                            $stmt->bind_param("ssdss", $fullName, $phoneNumber, 
                            $paymentMethod, $totalOrderCost, $itemsOrderedJson); 
 
 
                            // Attempt to execute the prepared statement 
                            if ($stmt->execute()) { 
                                echo "<div class='success-message'>"; 
                                echo "<p>Your order has been placed successfully and 
                                saved to the database!</p>"; 
                                echo "<p>Thank you for shopping with us.</p>"; 
                                echo "</div>"; 
                                writeToDebugLog("Order successfully saved to database.
                                 Order ID: " . $stmt->insert_id); 
 
                                // Display Order Summary 
                                echo "<h2>Order Details</h2>"; 
                                echo "<div class='summary-section'>"; 
                                echo "<div class='summary-item'><span class='summary-label'>
                                Customer Name:</span> <span class='summary-value'>"
                                 . htmlspecialchars($fullName) . "</span></div>"; 
                                echo "<div class='summary-item'><span class='summary-label'>
                                Phone Number:</span> <span class='summary-value'>"
                                 . htmlspecialchars($phoneNumber) . "</span></div>"; 
                                echo "<div class='summary-item'><span class='summary-label'>
                                Payment Method:</span> <span class='summary-value'>"
                                 . htmlspecialchars($paymentMethod) . "</span></div>"; 
                                echo "<div class='summary-item'><span class='summary-label'>
                                Order Date/Time:</span> <span class='summary-value'>"
                                 . date('Y-m-d H:i:s') . "</span></div>"; // Display current time 
                                echo "</div>"; 
 
                                echo "<h2>Items Ordered</h2>"; 
                                echo "<div class='summary-section'>"; 
                                if (!empty($itemsOrderedDetails)) { 
                                    foreach ($itemsOrderedDetails as $item) { 
                                        echo "<div class='summary-item'>"; 
                                        echo "<span class='summary-label'>" 
                                        . htmlspecialchars($item['name']) . 
                                        " (x" . $item['quantity'] . "):</span> "; 
                                        echo "<span class='summary-value'>KES " 
                                        . number_format($item['finalItemTotal'], 2) 
                                        . $item['discountMessage'] . "</span>"; 
                                        echo "</div>"; 
                                    } 
                                } else { 
                                    echo "<p>No items were successfully added to your order.</p>"; 
                                } 
                                echo "</div>"; 
 
                                echo "<div class='total-summary'>"; 
                                echo "Total Cost: KES " . number_format($totalOrderCost, 2); 
                                echo "</div>"; 
 
                            } else { 
                                $errors[] = "Error saving your order to the database.
                                Please try again later. (Error: " . $stmt->error . ")";
                                writeToDebugLog("Database insertion error: " . $stmt->error); 
                            } 
                            // Close statement 
                            $stmt->close(); 
                        } else { 
                            $errors[] = "Database query preparation failed. 
                            Please try again later. (Error: " . $conn->error . ")"; 
                            writeToDebugLog("Database statement preparation failed: " . 
                            $conn->error); 
                        } 
                    } 
                } 
 
                // Display any accumulated errors 
                if (!empty($errors)) { 
                    echo "<div class='error-message'>"; 
                    echo "<p>There were some issues with your order:</p>"; 
                    echo "<ul class='list-disc list-inside mt-2'>"; 
                    foreach ($errors as $error) { 
                        echo "<li>" . htmlspecialchars($error) . "</li>"; 
                    } 
                    echo "</ul>"; 
                    echo "</div>"; 
                    writeToDebugLog("Order processing failed due to validation/database errors: " . implode(", ", $errors)); 
                } 
 
            } else { 
                // If the page was accessed directly without a POST request 
                echo "<div class='error-message'>"; 
                echo "<p>Access Denied: This page should be accessed by submitting the order form.</p>"; 
                echo "</div>"; 
                writeToDebugLog("Access Denied: Script accessed without POST request."); 
            } 
 
            // Close database connection if it was opened 
            if ($conn) { 
                $conn->close(); 
                writeToDebugLog("Database connection closed."); 
            } 
        ?> 
        <a href="shop.php" class="back-button">Back to Shop</a> 
    </div> 
</body> 
</html> 
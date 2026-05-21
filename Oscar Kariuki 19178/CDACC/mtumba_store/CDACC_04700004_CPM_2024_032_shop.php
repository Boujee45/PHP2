<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Mtumba Store</title> 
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
        } 
        h1 { 
            color: #1e3a8a; /* Darker blue for headings */ 
            font-size: 2.5rem; /* Larger heading font size */ 
            font-weight: 700; /* Bold font weight */ 
            text-align: center; 
            margin-bottom: 1.5rem; 
        } 
        h2 { 
            color: #3b82f6; /* Medium blue for subheadings */ 
            font-size: 1.75rem; /* Subheading font size */ 
            font-weight: 600; 
            margin-bottom: 1rem; 
            border-bottom: 2px solid #bfdbfe; /* Underline effect */ 
            padding-bottom: 0.5rem; 
        } 
        .item-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); /* Responsive grid */ 
            gap: 1.5rem; /* Gap between grid items */ 
            margin-bottom: 2rem; 
        } 
        .item-card { 
            background-color: #f8fafc; /* Lightest gray for card background */ 
            border: 1px solid #e2e8f0; /* Light border */ 
            border-radius: 1rem; /* Rounded corners */ 
            padding: 1.5rem; 
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); /* Subtle shadow */ 
            display: flex; 
            flex-direction: column; 
            justify-content: space-between; 
        } 
        .item-card h3 { 
            font-size: 1.25rem; 
            font-weight: 600; 
            color: #1e3a8a; 
            margin-bottom: 0.5rem; 
        } 
        .item-card p { 
            font-size: 1rem; 
            color: #475569; 
            margin-bottom: 0.75rem; 
        } 
        .item-card .price { 
            font-size: 1.1rem; 
            font-weight: 700; 
            color: #065f46; /* Green for price */ 
            margin-bottom: 1rem; 
        } 
        .item-card input[type="checkbox"] { 
            margin-right: 0.75rem; 
            width: 1.25rem; /* Larger checkbox size */ 
            height: 1.25rem; /* Larger checkbox size */ 
            accent-color: #3b82f6; /* Accent color for checkbox */ 
        } 
        .item-card label { 
            display: flex; 
            align-items: center; 
            font-weight: normal; 
            color: #334155; 
            margin-bottom: 0.5rem; 
        } 
        .item-card .quantity-input { 
            width: 100%; /* Full width */ 
            padding: 0.5rem; 
            border: 1px solid #cbd5e1; 
            border-radius: 0.5rem; 
            font-size: 1rem; 
            text-align: center; 
            margin-top: 0.5rem; 
        } 
        label.form-label { /* Specific label for form fields outside item cards */ 
            font-weight: 600; 
            color: #475569; 
            margin-bottom: 0.5rem; 
            display: block; 
        } 
        input[type="text"], 
        input[type="tel"] { 
            width: 100%; 
            padding: 0.75rem; 
            border: 1px solid #cbd5e1; 
            border-radius: 0.75rem; 
            font-size: 1rem; 
            color: #334155; 
            box-sizing: border-box; 
        } 
        .payment-methods label { 
            display: flex; 
            align-items: center; 
            margin-bottom: 0.75rem; 
            font-weight: normal; 
            color: #334155; 
        } 
        .payment-methods input[type="radio"] { 
            margin-right: 0.75rem; 
            width: 1.25rem; 
            height: 1.25rem; 
            accent-color: #3b82f6; 
        } 
        .submit-button { 
            background-color: #3b82f6; /* Blue background */ 
            color: white; 
            padding: 1rem 1.5rem; 
            border-radius: 0.75rem; 
            font-size: 1.25rem; 
            font-weight: 700; 
            cursor: pointer; 
            transition: background-color 0.3s ease, transform 0.2s ease; 
            width: 100%; /* Full width button */ 
            margin-top: 1.5rem; 
            border: none; 
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3); 
        } 
        .submit-button:hover { 
            background-color: #2563eb; /* Darker blue on hover */ 
            transform: translateY(-2px); /* Slight lift effect */ 
        } 
        .submit-button:active { 
            transform: translateY(0); /* Press effect */ 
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
            .item-grid { 
                grid-template-columns: 1fr; /* Single column on small screens */ 
            } 
            .item-card { 
                padding: 1rem; 
            } 
            .item-card h3 { 
                font-size: 1.1rem; 
            } 
            .item-card p, .item-card .price { 
                font-size: 0.95rem; 
            } 
            label.form-label { 
                font-size: 0.9rem; 
            } 
            input[type="text"], input[type="tel"], .quantity-input { 
                padding: 0.6rem; 
                font-size: 0.9rem; 
            } 
            .submit-button { 
                padding: 0.8rem 1.2rem; 
                font-size: 1rem; 
            } 
        } 
    </style> 
</head> 
<body> 
    <div class="container"> 
        <h1>Welcome to Mtumba Store!</h1> 
        <p class="text-center text-gray-600 mb-6">Discover our unique 
        collection of pre-loved items.</p> 
 
        <!-- The form submits data to process_order.php using the POST method --> 
        <form action="CDACC_04700004_CPM_2024_032_process_order.php" method="POST" 
        class="space-y-8"> 
            <h2>Available Items</h2> 
            <?php 
                // Define the mtumba items using an associative array 
                // Each item has a name, description, and price. 
                $mtumbaItems = [ 
                    "jeans" => ["name" => "Vintage Denim Jeans", 
                    "description" => "Classic blue jeans, various sizes.", "price" => 800], 
                    "jackets" => ["name" => "Leather Jacket", "description" => 
                    "Stylish leather jacket, good condition.", "price" => 1500], 
                    "shoes" => ["name" => "Sneakers", "description" => "Comfortable sports sneakers
                    , assorted brands.", "price" => 1200], 
                    "dresses" => ["name" => "Summer Dress", "description" => 
                    "Light and airy summer dresses.", "price" => 750], 
                    "shirts" => ["name" => "Casual Shirts", "description" => 
                    "Assorted casual shirts, various patterns.", "price" => 500] 
                ]; 
            ?> 
 
            <div class="item-grid"> 
                <?php 
                    // Loop through each item to display it in a card format 
                    foreach ($mtumbaItems as $key => $item) { 
                        echo "<div class='item-card'>"; 
                        echo "<h3>" . htmlspecialchars($item['name']) . "</h3>"; 
                        echo "<p>" . htmlspecialchars($item['description']) . "</p>"; 
                        echo "<p class='price'>KES " . number_format($item['price'], 2) . "</p>"; 
                        echo "<label>"; 
                        // Checkbox for item selection. Name is an array to capture multiple selections. 
                        echo "<input type='checkbox' name='selected_items[]' value='" . 
                        htmlspecialchars($key) . "'>"; 
                        echo "Add to Cart"; 
                        echo "</label>"; 
                        // Quantity input for each item. Name format: quantity_[item_key] 
                        echo "<input type='number' name='quantity_" . htmlspecialchars
                        ($key) . "' min='1' value='1' class='quantity-input' 
                        placeholder='Quantity'>"; 
                        echo "</div>"; 
                    } 
                ?> 
            </div> 
 
            <h2>Your Details</h2> 
            <div class="space-y-4"> 
                <!-- Full Name Input --> 
                <div> 
                    <label for="fullName" class="form-label">Full Name:</label> 
                    <input type="text" id="fullName" name="fullName" placeholder=
                    "Your full name" required 
                           class="mt-1 focus:ring-blue-500 
                            focus:border-blue-500 block w-full shadow-sm sm:text-sm 
                            border-gray-300 rounded-md"> 
                </div> 
 
                <!-- Phone Number Input --> 
                <div> 
                    <label for="phoneNumber" class="form-label">Phone Number:</label> 
                    <input type="tel" id="phoneNumber" name="phoneNumber" 
                    placeholder="e.g., +254712345678" required 
                           class="mt-1 focus:ring-blue-500 focus:border-blue-500 
                           block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"> 
                </div> 
            </div> 
 
            <h2>Payment Method</h2> 
            <div class="payment-methods space-y-3"> 
                <!-- Payment Method Radio Buttons --> 
                <label> 
                    <input type="radio" name="paymentMethod" value="Mpesa" required> 
                    Mpesa 
                </label> 
                <label> 
                    <input type="radio" name="paymentMethod" value="Cash"> 
                    Cash 
                </label> 
                <label> 
                    <input type="radio" name="paymentMethod" value="Bank"> 
                    Bank Transfer 
                </label> 
            </div> 
 
            <!-- Submit Button --> 
            <button type="submit" class="submit-button"> 
                Place Order 
            </button> 
        </form> 
    </div> 
</body> 
</html>
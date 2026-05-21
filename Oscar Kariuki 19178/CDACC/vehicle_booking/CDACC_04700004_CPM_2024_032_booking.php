 <!--CDACC_04700004_CPM_2024_032
 Vehicle Service Booking System
 Name:Oscar Kariuki-->
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Booking Summary</title> 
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
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); /* Larger,softer shadow */ 
            max-width: 90%; /* Max width for responsiveness */ 
            width: 700px; /* Fixed width for larger screens */ 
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
        p, ul, li { 
            font-size: 1.1rem; 
            line-height: 1.7; 
        } 
        .summary-item { 
            display: flex; 
            justify-content: space-between; 
            padding: 0.5rem 0; 
            border-bottom: 1px dotted #e2e8f0; /* Dotted line for separation */ 
        } 
        .summary-item:last-child { 
            border-bottom: none; /* No border for the last item */ 
        } 
        .summary-label { 
            font-weight: 600; 
            color: #475569; 
        } 
        .summary-value { 
            color: #334155; 
        } 
        .total-cost { 
            font-size: 1.5rem; 
            font-weight: 700; 
            color: #1e3a8a; 
            text-align: right; 
            margin-top: 1.5rem; 
            padding-top: 1rem; 
            border-top: 2px solid #bfdbfe; 
        } 
        .discount-message { 
            background-color: #dbeafe; /* Light blue background for discount message */ 
            color: #1e40af; /* Dark blue text for discount message */ 
            padding: 1rem; 
            border-radius: 0.75rem; 
            margin-top: 1rem; 
            font-weight: 500; 
            text-align: center; 
        } 
        .error-message { 
            background-color: #fee2e2; /* Light red background for error message */ 
            color: #dc2626; /* Dark red text for error message */ 
            padding: 1rem; 
            border-radius: 0.75rem; 
            margin-top: 1rem; 
            font-weight: 500; 
            text-align: center; 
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
            margin-top: 2rem; 
            text-align: center; 
        } 
        .back-button:hover { 
            background-color: #475569; /* Darker gray on hover */ 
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
            p, ul, li { 
                font-size: 1rem; 
            } 
            .total-cost { 
                font-size: 1.25rem; 
            } 
        } 
    </style> 
</head> 
<body> 
    <div class="container"> 
        <h1>Service Booking Summary</h1> 
 
        <?php 
            // Check if the form was submitted using POST method 
            if ($_SERVER["REQUEST_METHOD"] == "POST") { 
                // Sanitize and retrieve customer details from POST data 
                /* htmlspecialchars() converts special characters to HTML entities to prevent 
                XSS attacks.*/ 
                $customerName = htmlspecialchars($_POST['customerName'] ?? 'N/A'); 
                $vehicleRegNo = htmlspecialchars($_POST['vehicleRegNo'] ?? 'N/A'); 
 
                // Define service prices using an associative array 
                // This makes it easy to look up prices by service name. 
                $servicePrices = [ 
                    "Oil Change" => 2500, 
                    "Engine Diagnostics" => 4000, 
                    "Brake Service" => 3000 
                ]; 
 
                $selectedServices = $_POST['services'] ?? []; /* Get selected services,
                 default to empty array if none*/
                $totalCost = 0; 
                $servicesRendered = []; // Array to store details of selected services 
 
                // Calculate total cost and list selected services 
                // Iterate through each selected service from the form. 
                foreach ($selectedServices as $service) { 
                    // Check if the selected service exists in our defined prices 
                    if (array_key_exists($service, $servicePrices)) { 
                        $price = $servicePrices[$service]; // Get the price for the service 
                        $totalCost += $price; // Add to total cost 
                        // Store the service name and its price for display 
                        $servicesRendered[] = ['name' => $service, 'price' => $price]; 
                    } 
                } 
 
                $discountApplied = false; 
                $discountAmount = 0; 
 
                // Apply discount if more than 2 services are selected 
                // The task specifies 5% off if more than 2 services. 
                if (count($selectedServices) > 2) { 
                    $discountAmount = $totalCost * 0.05; // Calculate 5% discount 
                    $totalCost -= $discountAmount; // Subtract discount from total cost 
                    $discountApplied = true; // Set flag to true 
                } 
        ?> 
 
        <!-- Display Customer and Vehicle Details --> 
        <div class="bg-blue-50 p-6 rounded-xl space-y-2"> 
            <div class="summary-item"> 
                <span class="summary-label">Customer Name:</span> 
                <span class="summary-value"><?php echo $customerName; ?></span> 
            </div> 
            <div class="summary-item"> 
                <span class="summary-label">Vehicle Registration No.:</span> 
                <span class="summary-value"><?php echo $vehicleRegNo; ?></span> 
            </div> 
        </div> 
 
        <!-- Display Selected Services --> 
        <h2>Selected Services</h2> 
        <?php if (!empty($servicesRendered)): ?> 
            <div class="bg-gray-50 p-6 rounded-xl"> 
                <?php foreach ($servicesRendered as $service): ?> 
                    <div class="summary-item"> 
                        <span class="summary-label"><?php echo $service['name']; ?>:</span> 
                        <span class="summary-value">KES <?php echo number_format($service['price']
                        , 2); ?></span> 
                    </div> 
                <?php endforeach; ?> 
            </div> 
        <?php else: ?> 
            <p class="error-message">No services were selected. Please go back and select 
                at least one service.</p> 
        <?php endif; ?> 
 
        <!-- Display Discount Information --> 
        <?php if ($discountApplied): ?> 
            <div class="discount-message"> 
                Congratulations! A 5% discount of KES <?php echo number_format($discountAmount, 2);
                 ?> has been applied for selecting more than 2 services. 
            </div> 
        <?php endif; ?> 
 
        <!-- Display Final Total Cost --> 
        <div class="total-cost"> 
            Total Cost: KES <?php echo number_format($totalCost, 2); ?> 
        </div> 
 
        <?php 
            } else { 
                // If the form was not submitted via POST, display an error message 
                echo "<p class='error-message'>Access Denied: This page should be 
                accessed via the service booking form.</p>"; 
            } 
        ?> 
        <a href="form.html" class="back-button">Back to Booking Form</a> 
    </div> 
</body> 
</html> 

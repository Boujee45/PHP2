 <!--CDACC_04700004_CPM_2024_032
 Online Bookstore Welcome and Product Info
 Name:Oscar Kariuki-->
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, 
initial-scale=1.0"> 
    <title>Online Bookstore</title> 
    <!-- Link to Tailwind CSS CDN for easy styling --> 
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
        p, ul { 
            font-size: 1.1rem; 
            line-height: 1.7; 
        } 
        .product-details div { 
            margin-bottom: 0.75rem; 
        } 
        .product-details span { 
            font-weight: 600; 
            color: #475569; 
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
        .footer-note { 
            font-size: 0.9rem; 
            color: #64748b; 
            text-align: center; 
            margin-top: 2rem; 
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
            p, ul { 
                font-size: 1rem; 
            } 
        } 
    </style> 
</head> 
<body> 
    <div class="container"> 
        <!-- PHP block for displaying current date and time --> 
        <?php 
            // Display current date and time 
            // The date() function formats a local date and time. 
            // 'l' for full weekday name, 'F' for full month name, 'j' 
            //for day of the month, 'Y' for year. 
            // 'H:i:s' for 24-hour format (hour:minute:second). 
            echo "<p class='text-right text-sm text-gray-500'>Current Date & Time: 
            " . date("l, F j, Y H:i:s") . "</p>"; 
        ?> 
 
        <!-- Main heading for the bookstore --> 
        <h1>Welcome to Our Online Bookstore!</h1> 
 
        <!-- Introduction section --> 
        <p> 
            We are excited to offer you a wide selection of books. Our 
            platform is designed to provide a seamless and enjoyable experience 
            for all book lovers. 
        </p>  
        <h2>Featured Product</h2>  
        <?php 
            // Declare variables for the product details 
            $bookTitle = "The Art of PHP Programming"; // String variable for book title 
            $author = "Jane Doe"; // String variable for author 
            $price = 29.99; // Float variable for price 
            $quantity = 5; // Integer variable for quantity 
            $inStock = true; // Boolean variable for stock status 
 
            // Perform and display calculations 
            // Calculate the total cost before any discounts 
            $totalCost = $price * $quantity; 
 
            // Initialize discount amount 
            $discount = 0; 
            // Conditional logic: Apply a 10% discount if quantity is 3 or more 
            if ($quantity >= 3) { 
                $discount = $totalCost * 0.10; // Calculate 10% discount 
                $totalCost -= $discount; // Apply the discount to the total cost 
                $discountApplied = true; // Flag to indicate discount was applied 
            } else { 
                $discountApplied = false; // No discount applied 
            } 
        ?> 
 
        <!-- Product details section --> 
        <div class="product-details bg-blue-50 p-6 rounded-xl"> 
            <div class="mb-2"><span class="font-semibold text-blue-800">
                Book Title:</span> <?php echo $bookTitle; ?></div> 
            <div class="mb-2"><span class="font-semibold text-blue-800">
                Author:</span> <?php echo $author; ?></div> 
            <div class="mb-2"><span class="font-semibold text-blue-800">
                Price per unit:</span> $<?php echo number_format($price, 2); ?>
            </div> 
            <div class="mb-2"><span class="font-semibold text-blue-800">
                Quantity:</span> <?php echo $quantity; ?></div> 
            <div class="mb-2"><span class="font-semibold text-blue-800">
                In Stock:</span> <?php echo $inStock ? "Yes" : "No"; ?>
            </div> 
            <div class="mb-2"><span class="font-semibold text-blue-800">
                Total Cost (before discount):</span> 
                $<?php echo number_format($price * $quantity + $discount, 2);
                 ?>
            </div> 
 
            <?php if ($discountApplied): ?> 
                <!-- Display discount information if applicable --> 
                <div class="discount-message"> 
                    A 10% discount of $<?php echo number_format($discount, 2);
                     ?> has been applied! 
                </div> 
            <?php endif; ?> 
 
            <div class="mt-4 text-xl font-bold text-blue-900"> 
                <span class="font-semibold">Final Total Cost:</span> $<?php 
                echo number_format($totalCost, 2); ?> 
            </div> 
        </div> 
 
        <!-- Developer comments section --> 
        <h2>Developer Comments</h2> 
        <ul class="list-disc list-inside bg-gray-50 p-6 rounded-xl"> 
            <li>This page demonstrates basic PHP variable declaration and usage.</li> 
            <li>It includes arithmetic operations for calculating total cost.</li> 
            <li>Conditional logic (<code>if</code> statement) is used to apply a discount based on quantity.</li> 
            <li>The <code>date()</code> function is used to display the current server date and time.</li> 
            <li>Tailwind CSS is utilized for responsive and modern styling.</li> 
        </ul> 
 
        <p class="footer-note"> 
            This is a basic demonstration for revision purposes. 
        </p> 
    </div> 
</body> 
</html>
<?php
// process-contact.php - BEAUTIFUL WORKING VERSION
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $education = $_POST['education'];
    $interest = $_POST['interest'] ?? 'Not specified';
    $message = $_POST['message'];
    
    // Database connection and insertion
    $db_success = false;
    $last_id = null;
    $error_message = "";
    
    $conn = mysqli_connect("localhost", "root", "", "women_empowerment");
    
    if ($conn) {
        $sql = "INSERT INTO registrations (name, email, phone, age, education, interest, message) 
                VALUES ('$name', '$email', '$phone', $age, '$education', '$interest', '$message')";
        
        if (mysqli_query($conn, $sql)) {
            $db_success = true;
            $last_id = mysqli_insert_id($conn);
        } else {
            $error_message = mysqli_error($conn);
        }
        mysqli_close($conn);
    } else {
        $error_message = "Database connection failed";
    }
    
    // Show beautiful success page
    showBeautifulPage($db_success, $name, $email, $phone, $age, $education, $interest, $message, $last_id, $error_message);
} else {
    header("Location: index.html");
    exit();
}

function showBeautifulPage($db_success, $name, $email, $phone, $age, $education, $interest, $message, $last_id, $error_message) {
    $currentDateTime = date('F j, Y \a\t g:i A');
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration Successful - Women Empowerment & Cyber Security</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            :root {
                --primary: #8A2BE2;
                --secondary: #FF69B4;
                --light: #F8F8FF;
                --dark: #333333;
                --white: #FFFFFF;
            }
            
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, var(--primary), var(--secondary));
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            
            .success-container {
                background: var(--white);
                padding: 50px;
                border-radius: 20px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.1);
                max-width: 800px;
                width: 100%;
            }
            
            .success-header {
                text-align: center;
                margin-bottom: 30px;
            }
            
            .success-icon {
                font-size: 4rem;
                color: #4CAF50;
                margin-bottom: 20px;
            }
            
            .success-header h1 {
                color: var(--primary);
                margin-bottom: 10px;
                font-size: 2.5rem;
            }
            
            .success-header p {
                color: var(--dark);
                font-size: 1.2rem;
                margin-bottom: 30px;
            }
            
            .user-data {
                background: var(--light);
                padding: 30px;
                border-radius: 15px;
                margin: 30px 0;
                text-align: left;
                border-left: 5px solid var(--primary);
            }
            
            .data-item {
                display: flex;
                margin-bottom: 15px;
                padding-bottom: 15px;
                border-bottom: 1px solid #eee;
            }
            
            .data-label {
                font-weight: 600;
                color: var(--primary);
                min-width: 150px;
            }
            
            .data-value {
                color: var(--dark);
                flex: 1;
            }
            
            .database-status {
                padding: 15px;
                border-radius: 10px;
                margin: 20px 0;
                font-weight: 500;
                text-align: center;
            }
            
            .db-success {
                background: #E8F5E8;
                color: #2E7D32;
                border: 1px solid #4CAF50;
            }
            
            .db-error {
                background: #FFEBEE;
                color: #C62828;
                border: 1px solid #F44336;
            }
            
            .back-btn {
                display: inline-block;
                padding: 15px 40px;
                background: var(--primary);
                color: var(--white);
                text-decoration: none;
                border-radius: 30px;
                font-weight: 500;
                transition: all 0.3s ease;
                margin-top: 20px;
            }
            
            .back-btn:hover {
                background: var(--secondary);
                transform: translateY(-3px);
                box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            }
            
            .timestamp {
                color: #666;
                font-style: italic;
                margin-top: 20px;
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="success-container">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <div class="success-header">
                <h1>🎉 Registration Successful!</h1>
                <p>Thank you for joining our Women Cyber Safety Program, <strong><?php echo htmlspecialchars($name); ?></strong>!</p>
            </div>
            
            <div class="database-status <?php echo $db_success ? 'db-success' : 'db-error'; ?>">
                <?php if($db_success): ?>
                    <i class="fas fa-database"></i> Your data has been securely stored in our database! Record ID: <?php echo $last_id; ?>
                <?php else: ?>
                    <i class="fas fa-exclamation-triangle"></i> Form submitted successfully! (Database issue: <?php echo htmlspecialchars($error_message); ?>)
                <?php endif; ?>
            </div>
            
            <div class="user-data">
                <h3 style="color: var(--primary); margin-bottom: 20px; text-align: center;">
                    <i class="fas fa-user-circle"></i> Your Registration Details
                </h3>
                
                <div class="data-item">
                    <span class="data-label">Full Name:</span>
                    <span class="data-value"><?php echo htmlspecialchars($name); ?></span>
                </div>
                
                <div class="data-item">
                    <span class="data-label">Email Address:</span>
                    <span class="data-value"><?php echo htmlspecialchars($email); ?></span>
                </div>
                
                <div class="data-item">
                    <span class="data-label">Phone Number:</span>
                    <span class="data-value"><?php echo htmlspecialchars($phone); ?></span>
                </div>
                
                <div class="data-item">
                    <span class="data-label">Age:</span>
                    <span class="data-value"><?php echo htmlspecialchars($age); ?> years</span>
                </div>
                
                <div class="data-item">
                    <span class="data-label">Education Level:</span>
                    <span class="data-value"><?php echo htmlspecialchars($education); ?></span>
                </div>
                
                <div class="data-item">
                    <span class="data-label">Area of Interest:</span>
                    <span class="data-value"><?php echo htmlspecialchars($interest); ?></span>
                </div>
                
                <div class="data-item">
                    <span class="data-label">Your Message:</span>
                    <span class="data-value"><?php echo htmlspecialchars($message); ?></span>
                </div>
                
                <div class="data-item">
                    <span class="data-label">Submission Time:</span>
                    <span class="data-value"><?php echo $currentDateTime; ?></span>
                </div>
            </div>
            
            <p style="color: #666; margin: 20px 0; text-align: center;">
                We've received your registration and will contact you at <strong><?php echo htmlspecialchars($email); ?></strong> within 24 hours.
            </p>
            
            <div style="text-align: center;">
                <a href="index.html" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Back to Website
                </a>
            </div>
            
            <div class="timestamp">
                Registration ID: #<?php echo $last_id ? $last_id : (rand(1000, 9999) . time() % 1000); ?>
            </div>
        </div>
        
        <script src="https://kit.fontawesome.com/your-fontawesome-kit.js"></script>
    </body>
    </html>
    <?php
}
?>
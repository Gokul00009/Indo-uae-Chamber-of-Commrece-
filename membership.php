<?php
require_once 'db.php';

$success = false;
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $company = $_POST['company'];
    $website = $_POST['website'];
    $country = $_POST['country'];
    $industry = $_POST['industry'];
    $description = $_POST['description'];

    $sql = "INSERT INTO membership_applications 
            (full_name, email, phone, company_name, company_website, country, industry, business_description) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $full_name, $email, $phone, $company, $website, $country, $industry, $description);

    if ($stmt->execute()) {
        $success = true;
    } else {
        $error_msg = "Database Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status | IUECC</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #30722d;
            --accent: #f4b400;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: #f4f7fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin: 0;
            padding: 20px;
        }

        .message-card {
            background: white;
            padding: 60px 40px;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.05);
            max-width: 550px;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .icon {
            font-size: 70px;
            margin-bottom: 25px;
        }

        .icon-success {
            color: #2ecc71;
        }

        .icon-error {
            color: #e74c3c;
        }

        h2 {
            color: var(--primary);
            margin-bottom: 15px;
            font-size: 28px;
            font-weight: 700;
        }

        p {
            color: #666;
            font-size: 16px;
            margin-bottom: 35px;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            padding: 15px 35px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            transition: 0.3s;
            box-shadow: 0 8px 20px rgba(48, 114, 45, 0.2);
        }

        .btn:hover {
            background: #1a4a18;
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(48, 114, 45, 0.3);
        }
    </style>
</head>

<body>

    <div class="message-card">
        <?php if ($success): ?>
            <div class="icon icon-success"><i class="fas fa-check-circle"></i></div>
            <h2>Application Submitted!</h2>
            <p>Your membership request for <strong><?php echo htmlspecialchars($company); ?></strong> is now under review.
                Our team will contact you at <strong><?php echo htmlspecialchars($email); ?></strong> with your login
                credentials.</p>
            <a href="index.html" class="btn">Return to Homepage</a>
        <?php else: ?>
            <div class="icon icon-error"><i class="fas fa-times-circle"></i></div>
            <h2>Submission Error</h2>
            <p><?php echo $error_msg; ?></p>
            <a href="membership.html" class="btn">Go Back & Try Again</a>
        <?php endif; ?>
    </div>

</body>

</html>
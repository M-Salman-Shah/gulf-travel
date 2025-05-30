<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Due Payment Reminder</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            max-width: 200px;
            margin-bottom: 20px;
        }
        .content {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
        }
        .amount {
            font-size: 24px;
            color: #dc3545;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 14px;
            color: #666;
        }
        .contact-info {
            margin-top: 20px;
            padding: 15px;
            background: #e9ecef;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ asset('theme/logo-mdc.jpg') }}" alt="Company Logo" class="logo">
        <h1>Payment Reminder</h1>
    </div>

    <div class="content">
        <p>Dear {{ $client->name }},</p>

        <p>This is a friendly reminder regarding your outstanding payment with our company. According to our records, you have an outstanding balance of:</p>

        <p class="amount">{{ number_format($client->due_payment, 2) }} AED</p>

        <p>Details of your account:</p>
        <ul>
            <li>Client ID: {{ $client->id }}</li>
            <li>Passport Number: {{ $client->passport }}</li>
            <li>Travel Agency: {{ $client->travelAgency?->name }}</li>
        </ul>

        <p>To maintain our excellent service and avoid any inconvenience, we kindly request you to settle this payment at your earliest convenience.</p>

        <p>You can make the payment through any of the following methods:</p>
        <ul>
            <li>Bank Transfer</li>
            <li>Cash Payment at our office</li>
            <li>Online Payment</li>
        </ul>

        <div class="contact-info">
            <p>If you have any questions or need assistance, please don't hesitate to contact us:</p>
            <p>Phone: 042-544-511</p>
            <p>Email: info@yourcompany.com</p>
            <p>Address: 301-5, AL BABTEIN BUILDING, 26TH st, AL KHABISI DUBAI.UAE</p>
        </div>

        <p>Thank you for your prompt attention to this matter.</p>

        <p>Best regards,<br>
        Your Company Name</p>
    </div>

    <div class="footer">
        <p>This is an automated message. Please do not reply to this email.</p>
        <p>© {{ date('Y') }} Your Company Name. All rights reserved.</p>
    </div>
</body>
</html> 
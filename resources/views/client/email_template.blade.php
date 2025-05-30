Dear {{ $client->name }},

This is a friendly reminder regarding your outstanding payment with our company. According to our records:

Total Invoice Amount: {{ number_format($client->invoices->sum('total_amount'), 2) }} AED
Total Amount Paid: {{ number_format($client->invoices->sum(function($invoice) { return $invoice->payments->sum('amount'); }), 2) }} AED
Outstanding Balance: {{ number_format($client->due_payment, 2) }} AED

Details of your account:
- Client ID: {{ $client->id }}
- Passport Number: {{ $client->passport }}
- Travel Agency: {{ $client->travelAgency?->name }}

To maintain our excellent service and avoid any inconvenience, we kindly request you to settle this payment at your earliest convenience.

You can make the payment through any of the following methods:
- Bank Transfer
- Cash Payment at our office
- Online Payment

If you have any questions or need assistance, please don't hesitate to contact us:
Phone: 042-544-511
Email: info@yourcompany.com
Address: 301-5, AL BABTEIN BUILDING, 26TH st, AL KHABISI DUBAI.UAE

Thank you for your prompt attention to this matter.

Best regards,
Your Company Name

---
This is an automated message. Please do not reply to this email.
© {{ date('Y') }} Your Company Name. All rights reserved. 
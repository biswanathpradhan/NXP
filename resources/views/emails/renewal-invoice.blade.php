<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Subscription Renewal Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #4F46E5;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9fafb;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }
        .invoice-details {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .subscription-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .total {
            font-weight: bold;
            font-size: 18px;
            color: #4F46E5;
        }
        .button {
            display: inline-block;
            background-color: #4F46E5;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #6b7280;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>HSL LABS</h1>
        <h2>Subscription Renewal Invoice</h2>
    </div>
    
    <div class="content">
        <p>Dear {{ $patient->name }},</p>
        
        <p>Your subscription(s) are expiring soon. Please find below the renewal invoice for your continued access to our premium supplements.</p>
        
        <div class="invoice-details">
            <h3>Invoice Details</h3>
            <p><strong>Invoice Number:</strong> {{ $invoice_number }}</p>
            <p><strong>Due Date:</strong> {{ $due_date->format('M d, Y') }}</p>
            <p><strong>Patient:</strong> {{ $patient->name }}</p>
            <p><strong>Email:</strong> {{ $patient->email }}</p>
            
            <h4>Expiring Subscriptions:</h4>
            @foreach($subscriptions as $subscription)
            <div class="subscription-item">
                <div>
                    <strong>{{ $subscription->product->name }}</strong><br>
                    <small>Expires: {{ $subscription->end_date->format('M d, Y') }}</small>
                </div>
                <div>${{ number_format($subscription->total_amount, 2) }}</div>
            </div>
            @endforeach
            
            <div class="subscription-item total">
                <div>Total Amount:</div>
                <div>${{ number_format($total_amount, 2) }}</div>
            </div>
        </div>
        
        <p>To continue your subscription and maintain uninterrupted access to our premium supplements, please complete your payment by the due date.</p>
        
        <p>If you have any questions or need assistance, please don't hesitate to contact our support team.</p>
        
        <p>Thank you for choosing HSL LABS for your nutritional supplement needs.</p>
        
        <p>Best regards,<br>
        HSL LABS Team</p>
    </div>
    
    <div class="footer">
        <p>This is an automated message. Please do not reply to this email.</p>
        <p>© {{ date('Y') }} HSL LABS. All rights reserved.</p>
    </div>
</body>
</html>

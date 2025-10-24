<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renewal Invoice - HSL LABS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #3b82f6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #1e40af;
            margin: 0;
            font-size: 28px;
        }
        .header p {
            color: #6b7280;
            margin: 5px 0 0 0;
        }
        .invoice-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        .patient-info, .invoice-info {
            background: #f8fafc;
            padding: 20px;
            border-radius: 6px;
        }
        .patient-info h3, .invoice-info h3 {
            margin: 0 0 15px 0;
            color: #374151;
            font-size: 16px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        .info-label {
            font-weight: 600;
            color: #4b5563;
        }
        .info-value {
            color: #1f2937;
        }
        .subscription-details {
            margin: 30px 0;
        }
        .subscription-details h3 {
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .subscription-item {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 20px;
            margin-bottom: 15px;
        }
        .subscription-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .subscription-name {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
        }
        .subscription-period {
            background: #3b82f6;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .subscription-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
        }
        .detail-item {
            text-align: center;
        }
        .detail-label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 5px;
        }
        .detail-value {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
        }
        .total-section {
            background: #1f2937;
            color: white;
            padding: 25px;
            border-radius: 8px;
            margin-top: 30px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .total-label {
            font-size: 18px;
        }
        .total-amount {
            font-size: 24px;
            font-weight: 700;
        }
        .payment-info {
            background: #fef3c7;
            border: 1px solid #f59e0b;
            border-radius: 6px;
            padding: 20px;
            margin-top: 30px;
        }
        .payment-info h4 {
            margin: 0 0 15px 0;
            color: #92400e;
        }
        .payment-methods {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .payment-method {
            background: white;
            padding: 15px;
            border-radius: 4px;
            border: 1px solid #d1d5db;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
        }
        .print-button {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 20px;
        }
        .print-button:hover {
            background: #2563eb;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <button onclick="window.print()" class="print-button">🖨️ Print Invoice</button>
        
        <div class="header">
            <h1>HSL LABS</h1>
            <p>Healthcare Subscription Laboratory Services</p>
            <p>Renewal Invoice</p>
        </div>

        <div class="invoice-details">
            <div class="patient-info">
                <h3>Patient Information</h3>
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <span class="info-value">{{ $patient->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $patient->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">{{ $patient->phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Patient ID:</span>
                    <span class="info-value">#{{ $patient->id }}</span>
                </div>
            </div>

            <div class="invoice-info">
                <h3>Invoice Information</h3>
                <div class="info-row">
                    <span class="info-label">Invoice Number:</span>
                    <span class="info-value">{{ $invoice_number }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Invoice Date:</span>
                    <span class="info-value">{{ now()->format('M d, Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Due Date:</span>
                    <span class="info-value">{{ $due_date->format('M d, Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Period:</span>
                    <span class="info-value">6 Months</span>
                </div>
            </div>
        </div>

        <div class="subscription-details">
            <h3>Subscription Renewal Details</h3>
            
            <div class="subscription-item">
                <div class="subscription-header">
                    <div class="subscription-name">HSL LABS Premium Subscription</div>
                    <div class="subscription-period">6 MONTHS</div>
                </div>
                <div class="subscription-details-grid">
                    <div class="detail-item">
                        <div class="detail-label">Start Date</div>
                        <div class="detail-value">{{ now()->format('M d, Y') }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">End Date</div>
                        <div class="detail-value">{{ now()->addMonths(6)->format('M d, Y') }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Monthly Rate</div>
                        <div class="detail-value">${{ number_format($monthly_rate, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="total-section">
            <div class="total-row">
                <span class="total-label">6-Month Subscription Fee:</span>
                <span class="total-amount">${{ number_format($total_amount, 2) }}</span>
            </div>
            <div class="total-row">
                <span class="total-label">Tax (8.5%):</span>
                <span class="total-amount">${{ number_format($tax_amount, 2) }}</span>
            </div>
            <div class="total-row" style="border-top: 2px solid #374151; padding-top: 10px; margin-top: 15px;">
                <span class="total-label">Total Amount Due:</span>
                <span class="total-amount">${{ number_format($final_total, 2) }}</span>
            </div>
        </div>

        <div class="payment-info">
            <h4>Payment Information</h4>
            <div class="payment-methods">
                <div class="payment-method">
                    <strong>Bank Transfer</strong><br>
                    <small>Account: 1234567890<br>
                    Routing: 987654321</small>
                </div>
                <div class="payment-method">
                    <strong>Credit Card</strong><br>
                    <small>Call: (555) 123-4567<br>
                    Online: www.hsllabs.com/pay</small>
                </div>
            </div>
            <p style="margin-top: 15px; font-size: 14px;">
                <strong>Note:</strong> Payment is due within 30 days of invoice date. 
                Late payments may result in service interruption.
            </p>
        </div>

        <div class="footer">
            <p>Thank you for choosing HSL LABS for your healthcare subscription needs.</p>
            <p>For questions about this invoice, please contact us at billing@hsllabs.com or (555) 123-4567</p>
        </div>
    </div>

    <script>
        // Auto-print when page loads (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renewal Invoice - HSL LABS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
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
            margin-bottom: 30px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 20px;
        }
        .company-name {
            font-size: 28px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 10px;
        }
        .company-tagline {
            color: #6b7280;
            font-size: 16px;
        }
        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .invoice-info, .patient-info {
            flex: 1;
        }
        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 20px;
        }
        .info-section h3 {
            color: #374151;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .info-section p {
            margin: 5px 0;
            color: #6b7280;
        }
        .subscription-details {
            margin: 30px 0;
        }
        .subscription-item {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .subscription-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .subscription-name {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
        }
        .subscription-period {
            background: #3b82f6;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .subscription-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        .detail-label {
            font-weight: 500;
            color: #374151;
        }
        .detail-value {
            color: #6b7280;
        }
        .total-section {
            margin-top: 30px;
            border-top: 2px solid #e5e7eb;
            padding-top: 20px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 5px 0;
        }
        .total-label {
            font-weight: 500;
            color: #374151;
        }
        .total-amount {
            font-weight: bold;
            color: #1f2937;
        }
        .payment-info {
            margin-top: 30px;
            padding: 20px;
            background: #f9fafb;
            border-radius: 8px;
            border-left: 4px solid #3b82f6;
        }
        .payment-info h3 {
            color: #1f2937;
            margin-bottom: 10px;
        }
        .payment-info p {
            color: #6b7280;
            margin: 5px 0;
        }
        .print-button {
            background: #3b82f6;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
        }
        .print-button:hover {
            background: #2563eb;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="header">
            <div class="company-name">HSL LABS</div>
            <div class="company-tagline">Premium Supplement Solutions</div>
        </div>

        <div class="invoice-details">
            <div class="invoice-info">
                <div class="invoice-title">Subscription Renewal Invoice</div>
                <div class="info-section">
                    <h3>Invoice Details</h3>
                    <p><strong>Invoice Number:</strong> REN-{{ time() }}-{{ $patient->id }}</p>
                    <p><strong>Date:</strong> {{ now()->format('M d, Y') }}</p>
                    <p><strong>Due Date:</strong> {{ now()->addDays(30)->format('M d, Y') }}</p>
                </div>
            </div>

            <div class="patient-info">
                <div class="info-section">
                    <h3>Patient Information</h3>
                    <p><strong>Name:</strong> {{ $patient->name }}</p>
                    <p><strong>Email:</strong> {{ $patient->email }}</p>
                    <p><strong>Phone:</strong> {{ $patient->phone }}</p>
                    @if($patient->address)
                        <p><strong>Address:</strong> {{ $patient->address }}</p>
                        @if($patient->city)
                            <p>{{ $patient->city }}, {{ $patient->state }} {{ $patient->zip_code }}</p>
                        @endif
                    @endif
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
                        <div class="detail-value">${{ number_format($monthlyRate, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="total-section">
            <div class="total-row">
                <span class="total-label">6-Month Subscription Fee:</span>
                <span class="total-amount">${{ number_format($totalAmount, 2) }}</span>
            </div>
            <div class="total-row">
                <span class="total-label">Tax (8.5%):</span>
                <span class="total-amount">${{ number_format($taxAmount, 2) }}</span>
            </div>
            <div class="total-row" style="border-top: 2px solid #374151; padding-top: 10px; margin-top: 15px;">
                <span class="total-label">Total Amount Due:</span>
                <span class="total-amount">${{ number_format($finalTotal, 2) }}</span>
            </div>
        </div>

        <div class="payment-info">
            <h3>Payment Information</h3>
            <p>Please contact your provider to process payment for this renewal.</p>
            <p>Payment methods accepted: Credit Card, Bank Transfer, Check</p>
            <p>For questions about this invoice, please contact your healthcare provider.</p>
        </div>

        <button class="print-button" onclick="window.print()">Print Invoice</button>
    </div>
</body>
</html>

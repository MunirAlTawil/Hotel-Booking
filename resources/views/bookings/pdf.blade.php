<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Receipt #{{ $booking->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            padding: 30px;
            color: #333;
            font-size: 12px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #057707;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #057707;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .header p {
            color: #666;
            font-size: 14px;
        }
        .booking-info {
            margin-bottom: 30px;
        }
        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .info-section {
            display: table-cell;
            width: 48%;
            vertical-align: top;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #057707;
            margin-right: 2%;
        }
        .info-section:last-child {
            margin-right: 0;
            margin-left: 2%;
        }
        .info-section h3 {
            color: #057707;
            margin-bottom: 12px;
            font-size: 16px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
        }
        .info-section p {
            margin: 6px 0;
            font-size: 12px;
        }
        .info-section strong {
            color: #045a06;
            display: inline-block;
            min-width: 120px;
        }
        .summary {
            background: #057707;
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .summary h2 {
            margin-bottom: 15px;
            font-size: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.3);
            padding-bottom: 10px;
        }
        .summary-item {
            display: table;
            width: 100%;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        .summary-item:last-child {
            border-bottom: none;
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            padding-top: 15px;
            border-top: 2px solid rgba(255,255,255,0.3);
        }
        .summary-label {
            display: table-cell;
            width: 70%;
        }
        .summary-value {
            display: table-cell;
            width: 30%;
            text-align: right;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
            color: #666;
            font-size: 11px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #057707;
            margin-bottom: 5px;
        }
        @page {
            margin: 20mm;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">🏨 Hotel Booking System</div>
        <h1>Booking Receipt</h1>
        <p>Official Booking Confirmation Document</p>
    </div>

    <div class="booking-info">
        <div class="info-row">
            <div class="info-section">
                <h3>Booking Information</h3>
                <p><strong>Booking ID:</strong> #{{ $booking->id }}</p>
                <p><strong>Booking Date:</strong> {{ $booking->created_at->format('F d, Y h:i A') }}</p>
                <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
                <p><strong>Number of Nights:</strong> {{ $booking->check_in->diffInDays($booking->check_out) }} nights</p>
            </div>

            <div class="info-section">
                <h3>Guest Information</h3>
                <p><strong>Name:</strong> {{ $booking->guest_name }}</p>
                <p><strong>Email:</strong> {{ $booking->guest_email }}</p>
                <p><strong>Phone:</strong> {{ $booking->guest_phone }}</p>
                @if($booking->special_requests)
                    <p><strong>Special Requests:</strong> {{ $booking->special_requests }}</p>
                @endif
            </div>
        </div>

        <div class="info-row">
            <div class="info-section">
                <h3>Hotel Information</h3>
                <p><strong>Hotel Name:</strong> {{ $booking->hotel->name }}</p>
                <p><strong>Location:</strong> {{ $booking->hotel->city }}, {{ $booking->hotel->country }}</p>
                <p><strong>Address:</strong> {{ $booking->hotel->address }}</p>
                <p><strong>Phone:</strong> {{ $booking->hotel->phone }}</p>
                <p><strong>Email:</strong> {{ $booking->hotel->email }}</p>
            </div>

            <div class="info-section">
                <h3>Room Information</h3>
                <p><strong>Room Name:</strong> {{ $booking->room->name }}</p>
                @if($booking->room->room_number)
                    <p><strong>Room Number:</strong> {{ $booking->room->room_number }}</p>
                @endif
                <p><strong>Check-in:</strong> {{ $booking->check_in->format('F d, Y') }}</p>
                <p><strong>Check-out:</strong> {{ $booking->check_out->format('F d, Y') }}</p>
                <p><strong>Number of Guests:</strong> {{ $booking->guests }}</p>
            </div>
        </div>
    </div>

    <div class="summary">
        <h2>Payment Summary</h2>
        <div class="summary-item">
            <div class="summary-label">Room Price per Night:</div>
            <div class="summary-value">${{ number_format($booking->room->price_per_night, 2) }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Number of Nights:</div>
            <div class="summary-value">{{ $booking->check_in->diffInDays($booking->check_out) }}</div>
        </div>
        @if($booking->payment)
            <div class="summary-item">
                <div class="summary-label">Payment Method:</div>
                <div class="summary-value">{{ ucfirst($booking->payment->payment_method) }}</div>
            </div>
            @if($booking->payment->payment_details && isset($booking->payment->payment_details['card_type']))
                <div class="summary-item">
                    <div class="summary-label">Card Type:</div>
                    <div class="summary-value">{{ ucfirst($booking->payment->payment_details['card_type']) }}</div>
                </div>
            @endif
            @if($booking->payment->transaction_id)
                <div class="summary-item">
                    <div class="summary-label">Transaction ID:</div>
                    <div class="summary-value">{{ $booking->payment->transaction_id }}</div>
                </div>
            @endif
        @endif
        <div class="summary-item">
            <div class="summary-label">Total Amount:</div>
            <div class="summary-value">${{ number_format($booking->total_amount, 2) }}</div>
        </div>
    </div>

    <div class="footer">
        <p><strong>Thank you for choosing our hotel booking system!</strong></p>
        <p>This is an official booking receipt. Please keep this document for your records.</p>
        <p>Generated on {{ now()->format('F d, Y h:i A') }}</p>
        <p style="margin-top: 10px; color: #999;">For any inquiries, please contact the hotel directly.</p>
    </div>
</body>
</html>

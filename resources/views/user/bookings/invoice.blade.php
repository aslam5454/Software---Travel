<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $booking->booking_ref }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            line-height: 1.4;
            padding: 30px;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            padding: 30px;
            border-radius: 10px;
            background: #fff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        td {
            padding: 10px;
            vertical-align: top;
        }
        .header-row td {
            padding-bottom: 40px;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #0f766e;
        }
        .invoice-title {
            text-align: right;
            font-size: 24px;
            color: #555;
            font-weight: 300;
        }
        .bill-to {
            font-size: 14px;
            color: #555;
            margin-bottom: 30px;
        }
        .bill-to strong {
            color: #111;
        }
        .details-table th {
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            padding: 12px;
            font-size: 14px;
            color: #475569;
            text-align: left;
        }
        .details-table td {
            border-bottom: 1px solid #f1f5f9;
            padding: 12px;
            font-size: 14px;
        }
        .totals-row td {
            text-align: right;
            padding: 8px 12px;
            font-size: 14px;
        }
        .total-amount {
            font-size: 20px;
            color: #0f766e;
            font-weight: bold;
        }
        .status-stamp {
            display: inline-block;
            padding: 8px 16px;
            border: 2px solid #22c55e;
            color: #22c55e;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 6px;
            margin-top: 30px;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid #f1f5f9;
            padding-top: 20px;
        }
    </style>
</head>
<body>

    <div class="invoice-box">
        <table>
            <tr class="header-row">
                <td>
                    <span class="logo">TravelSphere</span><br>
                    <span style="font-size: 12px; color: #94a3b8;">Discover Your Next Adventure</span>
                </td>
                <td class="invoice-title">
                    INVOICE<br>
                    <span style="font-size: 14px; color: #64748b;">Ref: {{ $booking->booking_ref }}</span><br>
                    <span style="font-size: 12px; color: #94a3b8;">Date: {{ $booking->created_at->format('M d, Y') }}</span>
                </td>
            </tr>
        </table>

        <table style="margin-bottom: 40px;">
            <tr>
                <td style="width: 50%;">
                    <div class="bill-to">
                        <strong>TravelSphere Headquarters</strong><br>
                        123 Travel Blvd<br>
                        San Francisco, CA, 94107<br>
                        United States
                    </div>
                </td>
                <td style="width: 50%;">
                    <div class="bill-to">
                        <strong>Bill To:</strong><br>
                        {{ $booking->user->name }}<br>
                        Email: {{ $booking->user->email }}<br>
                        Phone: {{ $booking->user->phone ?? 'N/A' }}
                    </div>
                </td>
            </tr>
        </table>

        <table class="details-table">
            <thead>
                <tr>
                    <th>Item Description</th>
                    <th>Booking Dates</th>
                    <th>Guests</th>
                    <th style="text-align: right;">Total Price</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>{{ $booking->bookable ? $booking->bookable->name : 'Travel Product' }}</strong><br>
                        <span style="font-size: 12px; color: #64748b;">Type: {{ class_basename($booking->bookable_type) }}</span>
                    </td>
                    <td>
                        {{ $booking->check_in ? $booking->check_in->format('M d, Y') : 'N/A' }}
                        @if($booking->check_out)
                            to {{ $booking->check_out->format('M d, Y') }}
                        @endif
                    </td>
                    <td>{{ $booking->guests }}</td>
                    <td style="text-align: right; font-weight: bold;">Rs. {{ number_format($booking->total_price) }}</td>
                </tr>
            </tbody>
        </table>

        <table class="totals-table" style="margin-top: 30px; margin-left: auto; width: 40%;">
            <tr class="totals-row">
                <td style="color: #64748b;">Subtotal:</td>
                <td style="font-weight: bold; width: 100px;">Rs. {{ number_format($booking->total_price) }}</td>
            </tr>
            <tr class="totals-row">
                <td style="color: #64748b;">Taxes & Fees:</td>
                <td style="font-weight: bold;">Rs. 0.00</td>
            </tr>
            <tr class="totals-row" style="border-top: 1px solid #e2e8f0;">
                <td style="color: #64748b; font-weight: bold;">Total Amount:</td>
                <td class="total-amount">Rs. {{ number_format($booking->total_price) }}</td>
            </tr>
        </table>

        @if($booking->status === 'confirmed')
            <div class="status-stamp">PAID</div>
        @else
            <div class="status-stamp" style="border-color: #f59e0b; color: #f59e0b;">PENDING</div>
        @endif

        <div class="footer">
            Thank you for choosing TravelSphere. Wishing you a wonderful and safe journey!<br>
            If you have any questions, please contact support at support@travelsphere.com
        </div>
    </div>

</body>
</html>

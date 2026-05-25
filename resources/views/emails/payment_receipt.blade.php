<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Receipt - TravelSphere</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f1f5f9; margin: 0; padding: 20px; color: #334155;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
        <!-- Header Banner -->
        <tr>
            <td align="center" style="background: linear-gradient(135deg, #0f766e 0%, #115e59 100%); padding: 40px 20px; color: #ffffff;">
                <h1 style="margin: 0; font-size: 28px; font-weight: bold; letter-spacing: 1px;">TravelSphere</h1>
                <p style="margin: 5px 0 0 0; font-size: 14px; opacity: 0.8;">Payment Confirmation Receipt</p>
            </td>
        </tr>
        <!-- Content Body -->
        <tr>
            <td style="padding: 40px 30px;">
                <h2 style="color: #0f766e; margin-top: 0; font-size: 20px;">Thank You for Your Payment!</h2>
                <p style="font-size: 15px; line-height: 1.6;">Dear <strong>{{ $payment->user->name }}</strong>,</p>
                <p style="font-size: 15px; line-height: 1.6; margin-bottom: 25px;">Your payment for booking reference <strong>{{ $payment->booking ? $payment->booking->booking_ref : 'N/A' }}</strong> has been processed successfully. Please retain this email as a proof of transaction.</p>
                
                <!-- Payment Receipt Table -->
                <table border="0" cellpadding="12" cellspacing="0" width="100%" style="background-color: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 25px; font-size: 14px;">
                    <tr>
                        <td width="40%" style="color: #64748b; font-weight: bold;">Transaction ID:</td>
                        <td width="60%" style="color: #1e293b; font-family: monospace;"><code>{{ $payment->transaction_id }}</code></td>
                    </tr>
                    <tr>
                        <td style="color: #64748b; font-weight: bold;">Booking Ref:</td>
                        <td style="color: #0f766e; font-weight: bold;">{{ $payment->booking ? $payment->booking->booking_ref : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td style="color: #64748b; font-weight: bold;">Payment Method:</td>
                        <td style="color: #1e293b; text-uppercase: uppercase;">{{ $payment->payment_method }}</td>
                    </tr>
                    <tr>
                        <td style="color: #64748b; font-weight: bold;">Transaction Date:</td>
                        <td style="color: #1e293b;">{{ $payment->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td style="color: #64748b; font-weight: bold;">Payment Status:</td>
                        <td style="color: #1e293b;">
                            <span style="font-size: 11px; padding: 3px 8px; background-color: #d1e7dd; border-radius: 4px; color: #0f5132; font-weight: bold;">SUCCESS</span>
                        </td>
                    </tr>
                    <tr style="border-top: 1px solid #cbd5e1;">
                        <td style="color: #64748b; font-weight: bold; padding-top: 15px;">Amount Paid:</td>
                        <td style="color: #0f766e; font-weight: bold; font-size: 20px; padding-top: 15px;">₹{{ number_format($payment->amount) }}</td>
                    </tr>
                </table>
                
                <p style="font-size: 14px; line-height: 1.6;">You can view and download a copy of the formal PDF invoice for this booking directly in your traveler bookings history panel.</p>
                
                <table border="0" cellpadding="0" cellspacing="0" align="center" style="margin-top: 30px; margin-bottom: 10px;">
                    <tr>
                        <td align="center" style="background-color: #0f766e; border-radius: 8px;">
                            <a href="{{ route('bookings.index') }}" target="_blank" style="display: inline-block; padding: 12px 25px; color: #ffffff; text-decoration: none; font-weight: bold; font-size: 14px;">Go to My Bookings</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- Footer -->
        <tr>
            <td align="center" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 30px; color: #94a3b8; font-size: 11px; line-height: 1.5;">
                <p style="margin: 0 0 5px 0;">&copy; {{ date('Y') }} TravelSphere. All rights reserved.</p>
                <p style="margin: 0;">123 Travel Blvd, San Francisco, CA, 94107, USA</p>
                <p style="margin: 10px 0 0 0;">Questions about your billing? Contact <a href="mailto:billing@travelsphere.com" style="color: #0f766e; text-decoration: none;">billing@travelsphere.com</a></p>
            </td>
        </tr>
    </table>
</body>
</html>

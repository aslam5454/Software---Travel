<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking Confirmation - TravelSphere</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f1f5f9; margin: 0; padding: 20px; color: #334155;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
        <!-- Header Banner -->
        <tr>
            <td align="center" style="background: linear-gradient(135deg, #0f766e 0%, #115e59 100%); padding: 40px 20px; color: #ffffff;">
                <h1 style="margin: 0; font-size: 28px; font-weight: bold; letter-spacing: 1px;">TravelSphere</h1>
                <p style="margin: 5px 0 0 0; font-size: 14px; opacity: 0.8;">Discover Your Next Adventure</p>
            </td>
        </tr>
        <!-- Content Body -->
        <tr>
            <td style="padding: 40px 30px;">
                <h2 style="color: #0f766e; margin-top: 0; font-size: 20px;">Booking Confirmed!</h2>
                <p style="font-size: 15px; line-height: 1.6;">Dear <strong>{{ $booking->user->name }}</strong>,</p>
                <p style="font-size: 15px; line-height: 1.6; margin-bottom: 25px;">Thank you for booking with TravelSphere. Your booking request has been created and registered in our system under reference number <strong>{{ $booking->booking_ref }}</strong>.</p>
                
                <!-- Reservation Details Card -->
                <table border="0" cellpadding="12" cellspacing="0" width="100%" style="background-color: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 25px; font-size: 14px;">
                    <tr>
                        <td width="40%" style="color: #64748b; font-weight: bold;">Reservation Ref:</td>
                        <td width="60%" style="color: #0f766e; font-weight: bold;">{{ $booking->booking_ref }}</td>
                    </tr>
                    <tr>
                        <td style="color: #64748b; font-weight: bold;">Travel Product:</td>
                        <td style="color: #1e293b; font-weight: bold;">
                            {{ $booking->bookable ? $booking->bookable->name : 'N/A' }} 
                            <span style="font-size: 11px; padding: 2px 6px; background-color: #e2e8f0; border-radius: 4px; color: #475569; margin-left: 5px;">{{ class_basename($booking->bookable_type) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="color: #64748b; font-weight: bold;">Check-In / Travel Date:</td>
                        <td style="color: #1e293b;">{{ $booking->check_in ? $booking->check_in->format('M d, Y') : 'N/A' }}</td>
                    </tr>
                    @if($booking->check_out)
                        <tr>
                            <td style="color: #64748b; font-weight: bold;">Check-Out Date:</td>
                            <td style="color: #1e293b;">{{ $booking->check_out->format('M d, Y') }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="color: #64748b; font-weight: bold;">Guests:</td>
                        <td style="color: #1e293b;">{{ $booking->guests }} traveler(s)</td>
                    </tr>
                    <tr style="border-top: 1px solid #cbd5e1;">
                        <td style="color: #64748b; font-weight: bold; padding-top: 15px;">Total Estimated Cost:</td>
                        <td style="color: #0f766e; font-weight: bold; font-size: 18px; padding-top: 15px;">₹{{ number_format($booking->total_price) }}</td>
                    </tr>
                </table>
                
                @if($booking->notes)
                    <div style="background-color: #fffbeb; border: 1px solid #fef3c7; border-radius: 8px; padding: 15px; margin-bottom: 25px;">
                        <span style="display: block; font-weight: bold; color: #b45309; font-size: 13px; margin-bottom: 5px;">Traveler Notes:</span>
                        <p style="margin: 0; font-size: 13px; color: #78350f; line-height: 1.5;">{{ $booking->notes }}</p>
                    </div>
                @endif
                
                <p style="font-size: 14px; line-height: 1.6;">If this booking is currently in **Pending Payment** status, please complete your checkout securely in your travel dashboard to guarantee reservation holds.</p>
                
                <table border="0" cellpadding="0" cellspacing="0" align="center" style="margin-top: 30px; margin-bottom: 10px;">
                    <tr>
                        <td align="center" style="background-color: #0f766e; border-radius: 8px;">
                            <a href="{{ route('bookings.show', $booking->id) }}" target="_blank" style="display: inline-block; padding: 12px 25px; color: #ffffff; text-decoration: none; font-weight: bold; font-size: 14px;">View Booking Details</a>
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
                <p style="margin: 10px 0 0 0;">Need assistance? Contact support at <a href="mailto:support@travelsphere.com" style="color: #0f766e; text-decoration: none;">support@travelsphere.com</a></p>
            </td>
        </tr>
    </table>
</body>
</html>

<!DOCTYPE html>
<html>

<head>
    <title>New Product Order Received</title>
</head>

<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f0f2f5;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f0f2f5; padding: 30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0"
                    style="background-color: #ffffff; border-radius: 8px; overflow: hidden;">

                    {{-- Header --}}
                    <tr style="background-color: #061244;">
                        <td align="center" style="padding: 20px;">
                            <img src="{{ getLogoUrl() }}" alt="TheyCal" style="height: 60px;">
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding: 30px;">
                            <h2 style="color: #333333;">Dear {{ $data['customer_name'] ?? 'Customer' }},</h2>

                            <p style="color: #555555; font-size: 16px; line-height: 1.6;">
                                You have received a new enquiry with the following details:
                            </p>

                            <h3 style="color: #061244;">Order Details:</h3>

                            <p style="font-size: 16px; color: #555;"><strong>Product Name:</strong>
                                {{ $data['product_name'] ?? '' }}</p>
                            <p style="font-size: 16px; color: #555;"><strong>Product Price:</strong>
                                {{ $data['product_price'] ?? '' }}</p>
                            <p style="font-size: 16px; color: #555;"><strong>Address:</strong>
                                {{ $data['address'] ?? '' }}</p>
                            <p style="font-size: 16px; color: #555;"><strong>Payment Type:</strong>
                                {{ $data['payment_type'] ?? '' }}</p>
                            <p style="font-size: 16px; color: #555;"><strong>Ordered At:</strong>
                                {{ $data['order_date'] ?? '' }}</p>


                            <h3 style="color: #061244;">Shipping Address:</h3>
                            <p style="font-size: 16px; color: #555;">{{ $data['address'] ?? '' }}</p>

                            <p style="color: #555555; font-size: 16px; line-height: 1.6; margin-top: 20px;">
                                Please confirm availability, total cost (including taxes/shipping), and the estimated
                                delivery timeline.
                                If you require any additional information to process the order, feel free to let me
                                know.
                            </p>

                            <p style="margin-top: 30px; color: #333333;">
                                <strong>Best regards,<br>Theycal.me Team</strong>
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr style="background-color: #061244; color: #ffffff;">
                        <td align="center" style="padding: 30px; text-align: center;">

                            {{-- Social Icons --}}
                            <div style="margin-bottom: 25px;">
                                <a href="#" style="margin: 0 8px;">
                                    <img src="https://img.icons8.com/ios-filled/50/ffffff/facebook-new.png" width="35"
                                        alt="Facebook">
                                </a>
                                <a href="#" style="margin: 0 8px;">
                                    <img src="https://img.icons8.com/ios-filled/50/ffffff/twitter.png" width="35"
                                        alt="Twitter">
                                </a>
                                <a href="#" style="margin: 0 8px;">
                                    <img src="https://img.icons8.com/ios-filled/50/ffffff/linkedin.png" width="35"
                                        alt="LinkedIn">
                                </a>
                                <a href="#" style="margin: 0 8px;">
                                    <img src="https://img.icons8.com/ios-filled/50/ffffff/instagram-new.png" width="35"
                                        alt="Instagram">
                                </a>
                            </div>

                            <div style="font-size: 14px; color: #ffffff; line-height: 1.6;">
                                <p><strong>Email:</strong> <a href="mailto:support@theycal.me"
                                        style="color: #ffffff;">support@theycal.me</a></p>
                                <p><strong>Website:</strong> <a href="{{ config('app.url') }}"
                                        style="color: #ffffff;">{{ config('app.url') }}</a></p>
                                <!-- <p style="margin-top: 10px;">
                                    <strong>Office address:</strong><br>
                                    165, Thiruganasamandar Street,<br>
                                    Anna Nagar, Chennai, Tamil Nadu 600040
                                </p> -->
                                <p style="font-size: 12px; color: #cccccc; margin-top: 15px;">
                                    © {{ date('Y') }} TheyCal. All rights reserved.
                                </p>
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
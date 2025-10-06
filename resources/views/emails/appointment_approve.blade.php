<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Appointment Approved</title>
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
                            <img src="{{ asset(getAppLogo()) }}" alt="{{ getAppName() }}" style="height: 60px;">
                        </td>
                    </tr>

                    {{-- Body --}}

                    <tr>
                        <td style="padding: 30px;">
                            <h2 style="color: #333333;">Dear {{ $input['name'] }},</h2>

                            <p style="color: #555555; font-size: 16px; line-height: 1.6;">
                                Thank you for scheduling an appointment with us.
                            </p>

                            <p style="color: #555555; font-size: 16px; line-height: 1.6;">
                                This email is to confirm your appointment as follows:
                            </p>

                            <p style="margin-top: 20px; color: #555555; font-size: 16px; line-height: 1.6;">
                                <strong>Date:</strong> {{ $input['date'] }}<br>
                                <strong style="color: #555555;">Time:</strong> {{ $input['from_time'] }} to {{ $input['to_time'] }}<br>
                                <strong style="color: #555555;">Location:</strong> {{ $input['location'] }}<br>
                                <strong style="color: #555555;">Service/Meeting Purpose:</strong> {{ $input['purpose'] }}
                            </p>

                            <p style="margin-top: 20px; color: #555555; font-size: 16px; line-height: 1.6;">
                                If you have any questions or need to reschedule, feel free to contact us at
                                {{ $vcard->phone ?? 'N/A' }} or {{ $vcard->email ?? 'N/A' }}.
                            </p>

                            <p style="margin-top: 20px; color: #555555; font-size: 16px; line-height: 1.6;">
                                We look forward to seeing you then!
                            </p>

                            <p style="margin-top: 30px; color: #333333;">
                                <strong>Best regards,</strong><br>
                                {{ $vcard->first_name . ' ' . $vcard->last_name }}<br>
                                {{ $vcard->occupation }}<br>
                                {{ $vcard->company }}<br>
                                {{ $vcard->phone }} | {{ $vcard->email }}<br>
                                <a href="{{ $input['website'] }}" style="color: #061244;">{{ $input['website'] }}</a>
                            </p>

                        </td>
                    </tr>


                    {{-- Footer --}}
                    <tr style="background-color: #061244; color: #ffffff;">
                        <td align="center" style="padding: 30px; text-align: center;">

                            {{-- ✅ White Circle Social Icons --}}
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

                            <div style="font-size: 14px; color: #ffffff; line-height: 1.6; text-align: center;">
                                <p style="margin: 5px 0; text-align: center;"><strong>Email:</strong> <a
                                        href="mailto:support@theycal.me"
                                        style="color: #ffffff; text-decoration: none;">support@theycal.me</a></p>
                                <p style="margin: 5px 0; text-align: center;"><strong>Website:</strong> <a
                                        href="{{ config('app.url') }}"
                                        style="color: #ffffff; text-decoration: none;">{{ config('app.url') }}</a></p>
                                <!-- <p style="margin-top: 10px; text-align: center;">
                                    <strong>Office address:</strong><br>
                                    165, Thiruganasamandar Street,<br>
                                    Anna Nagar, Chennai, Tamil Nadu 600040
                                </p> -->
                                <p style="font-size: 12px; text-align: center; color: #cccccc; margin-top: 15px;">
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
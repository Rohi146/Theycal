<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us Enquiry</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f0f2f5;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f0f2f5; padding: 30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden;">
                    <!-- Header -->
                    <tr style="background-color: #061244;">
                        <td align="center" style="padding: 20px;">
                            <img src="{{ getLogoUrl() }}" alt="{{ getAppName() }}" style="height: 60px;">
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 30px;">
                                  <!-- <h2 style="color: #333333;">Dear {{ $input['name'] }},</h2> -->

                            <p style="color: #555555; font-size: 16px; line-height: 1.6;">
                             You have received a new enquiry with the following details:
                            </p>
                            <p style="font-size: 16px; color: #555;">
                                <strong>{{ __('messages.mail.name') }}</strong> {{ $input['name'] }}
                                <br>
                                <strong>{{ __('messages.mail.email') }}</strong> {{ $input['email'] }}
                                <br>
                                <strong>{{ __('messages.common.subject') }}</strong> {{ $input['subject'] }}
                                <br>
                                <strong>{{ __('messages.mail.messages') }}</strong> {{ $input['message'] }}
                            </p>

                            <p style="color: #555555; font-size: 16px; line-height: 1.6;">
                            Please follow up with the customer at your earliest convenience.
                            </p>
                             <p style="margin-top: 30px; color: #333333;">
                                <strong>Best regards,<br>{{ getAppName() }}</strong>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr style="background-color: #061244; color: #ffffff;">
                        <td align="center" style="padding: 30px; text-align: center;">
                            <!-- Social Icons -->
                            <div style="margin-bottom: 25px;">
                                <a href="#" style="margin: 0 8px;">
                                    <img src="https://img.icons8.com/ios-filled/50/ffffff/facebook-new.png" width="35" alt="Facebook">
                                </a>
                                <a href="#" style="margin: 0 8px;">
                                    <img src="https://img.icons8.com/ios-filled/50/ffffff/twitter.png" width="35" alt="Twitter">
                                </a>
                                <a href="#" style="margin: 0 8px;">
                                    <img src="https://img.icons8.com/ios-filled/50/ffffff/linkedin.png" width="35" alt="LinkedIn">
                                </a>
                                <a href="#" style="margin: 0 8px;">
                                    <img src="https://img.icons8.com/ios-filled/50/ffffff/instagram-new.png" width="35" alt="Instagram">
                                </a>
                            </div>

                            <!-- Contact Info -->
                            <div style="font-size: 14px; color: #ffffff; line-height: 1.6; text-align: center;">
                                <p style="margin: 5px 0; text-align: center;">
                                    <strong>Email:</strong> 
                                    <a href="mailto:support@theycal.me" style="color: #ffffff; text-decoration: none;">support@theycal.me</a>
                                </p>
                                <p style="margin: 5px 0; text-align: center;">
                                    <strong>Website:</strong> 
                                    <a href="{{ config('app.url') }}" style="color: #ffffff; text-decoration: none;">{{ config('app.url') }}</a>
                                </p>
                                <p style="font-size: 12px; text-align: center; color: #cccccc; margin-top: 15px;">
                                    © {{ date('Y') }} {{ getAppName() }}. All rights reserved.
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
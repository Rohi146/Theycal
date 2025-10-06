<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Blog from {{ $vcardName }}</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f0f2f5;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f0f2f5; padding: 30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; text-align: center;">

                    {{-- Header --}}
                    <tr style="background-color: #061244;">
                        <td align="center" style="padding: 20px;">
                            <img src="{{ asset(getAppLogo()) }}" alt="{{ getAppName() }}" style="height: 60px; object-fit: contain;">
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding: 30px;">
                            <h2 style="color: #061244; font-size: 20px;">Hello,</h2>

                            <p style="font-size: 16px; color: #333333;">
                                <strong>{{ $vcardName }}</strong> just posted a new blog.
                            </p>

                            <h3 style="font-size: 18px; color: #000000; margin: 20px 0;">{{ $blogTitle }}</h3>

                            <p style="font-size: 16px; color: #333333;">
                                Click below to read it:
                            </p>

                            <p style="margin: 20px 0;">
                                <a href="{{ url($vcard->url_alias . '/blog/' . $blogSlug) }}"
                                   style="display: inline-block; padding: 12px 24px; background-color: #061244; color: #ffffff; text-decoration: none; border-radius: 4px; font-size: 16px;">
                                    Read the Blog
                                </a>
                            </p>

                            <p style="margin-top: 30px; font-size: 16px; color: #333;">
                                Thank you for subscribing!<br>
                                <strong>Team {{ getAppName() }}</strong>
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr style="background-color: #061244; color: #ffffff;">
                        <td align="center" style="padding: 30px;">

                            {{-- Social Icons --}}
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

                            <div style="font-size: 14px; color: #ffffff; line-height: 1.6; text-align: center;">
                                <p style="margin: 5px 0;"><strong>Email:</strong> 
                                    <a href="mailto:support@theycal.me" style="color: #ffffff; text-decoration: none;">support@theycal.me</a>
                                </p>
                                <p style="margin: 5px 0;"><strong>Website:</strong> 
                                    <a href="{{ config('app.url') }}" style="color: #ffffff; text-decoration: none;">{{ config('app.url') }}</a>
                                </p>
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

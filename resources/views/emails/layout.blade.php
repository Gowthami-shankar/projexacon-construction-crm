<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('subject', 'CRM Notification')</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: none; width: 100% !important;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f3f4f6; padding: 20px 0;">
        <tr>
            <td align="center" valign="top">
                <!-- Email Wrapper (600px Max) -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 8px; border: 1px solid #e5e7eb; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05); overflow: hidden;">
                    
                    <!-- Header -->
                    <tr>
                        <td align="center" valign="top" style="background-color: #1f2937; padding: 26px; border-bottom: 4px solid #3b82f6; text-align: center;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" valign="middle">
                                        <!-- Sleek ProjexaCon Logo -->
                                        <table border="0" cellpadding="0" cellspacing="0" style="display: inline-table;">
                                            <tr>
                                                <td valign="middle" style="background: linear-gradient(135deg, #1f3c88 0%, #3b82f6 100%); color: #ffffff; font-weight: bold; font-size: 22px; padding: 6px 14px; border-radius: 6px; box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);">
                                                    P
                                                </td>
                                                <td valign="middle" style="padding-left: 12px; font-weight: 700; font-size: 24px; color: #ffffff; letter-spacing: 0.5px;">
                                                    ProjexaCon
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding-top: 10px; color: #9ca3af; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 1px;">
                                        Construction CRM Notification
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td align="left" valign="top" style="padding: 30px; background-color: #ffffff; color: #374151; font-size: 15px; line-height: 1.6;">
                            @yield('content')
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" valign="top" style="background-color: #f9fafb; padding: 20px; border-top: 1px solid #e5e7eb; text-align: center; color: #9ca3af; font-size: 12px;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" style="font-weight: bold; color: #4b5563; padding-bottom: 4px;">
                                        ProjexaCon Construction CRM
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding-bottom: 12px;">
                                        Streamlining builds, communication, and handovers.
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="color: #cbd5e1; font-size: 11px;">
                                        This is an automated system notification. Please do not reply directly to this email.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>

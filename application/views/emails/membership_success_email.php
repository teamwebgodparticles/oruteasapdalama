<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Membership Confirmed</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
</head>

<body style="margin:0; padding:0; background-color:#f4f4f4; font-family:Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f4; padding:40px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="background-color:#381059; padding:20px;">
                            <h1 style="margin:0; color:#ffffff; font-size:22px;">Membership Confirmed 🎉</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px;">
                            <p style="font-size:18px; color:#555;margin-bottom:0;">
                                Hi <strong><?php echo html_escape($user->name); ?></strong>,
                            </p>
                            <p style="font-size:18px; color:#555;margin-bottom:0;">
                                Welcome to the OTS Membership!
                            </p>
                            <p style="font-size:18px; color:#555;margin-bottom:0;">
                                Your registration is confirmed, and you're now officially part of the inner circle. We'll be sending your member updates, early-access links, and next steps directly to you.
                            </p>
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin:30px 0;">
                                <tr>
                                    <td align="center">
                                        <table width="380" cellpadding="0" cellspacing="0" style="
                background-color:#000;
                border-radius:18px;
                padding:25px;
                color:#3e2a07;
            ">
                                            <tr>
                                                <td align="right" valign="top">
                                                    <img src="https://www.oruteasapdalama.com/assets/images/logo-white.png"
                                                        alt="OTS"
                                                        height="26"
                                                        style="display:block; filter: drop-shadow(0px 1px 2px rgba(0,0,0,0.3));">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-top:20px; font-family: Arial, sans-serif; font-size:10px; letter-spacing:1px; color:#fff; font-weight:bold;">
                                                    Membership ID
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="
                        padding:5px 0 20px;
                        font-size:24px;
                        letter-spacing:3px;
                        font-weight:bold;
                        font-family: 'Arvo', serif;
                        color:#fff;
                    ">
                                                    <?php echo html_escape($member_id); ?>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
                                                    <table width="100%" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            <td style="font-family:Arial, sans-serif; font-size:9px; color:#fff; font-weight:bold;">
                                                                NAME
                                                            </td>
                                                            <td align="right" style="font-family:Arial, sans-serif; font-size:9px; color:#fff; font-weight:bold;">
                                                                VALID
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="padding-top:2px; font-size:15px; font-weight:bold; text-transform:uppercase; color:#fff;">
                                                                <?php echo html_escape($user->name); ?>
                                                            </td>
                                                            <td align="right" style="padding-top:2px; font-size:15px; font-weight:bold; color:#fff;">
                                                                <?php echo html_escape($expiry_date); ?>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td align="center" style="padding-top:20px;">
                                                    <img src="https://www.oruteasapdalama.com/assets/images/ezhuthupizhai_initiative.png"
                                                        alt="Ezhuthupizhai Initiative"
                                                        height="26"
                                                        style="display:block; margin:0 auto; filter: drop-shadow(0px 1px 2px rgba(0,0,0,0.3));">
                                                </td>
                                            </tr>

                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <p style="font-size:18px; color:#555;margin-bottom:0;">
                                Thank you for being here — looking forward to a year filled with stories and tea.
                            </p>
                            <p style="font-size:12px; color:#555; margin-top:0;">
                                Note: Use your registered email to book events.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="background:#333333; padding:20px;">
                            <p style="margin:5px 0px; color:#ffffff; font-size:15px;">
                                Warm regards,
                            </p>
                            <p style="margin:5px 0px; color:#ffffff; font-size:15px;">
                                Tea’m Oru Tea Sapdalama
                            </p>
                            <p style="margin:5px 0px; color:#ffffff; font-size:15px;">
                                <a href="www.oruteasapdalama.com" style="color:#ffffff;">www.oruteasapdalama.com</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
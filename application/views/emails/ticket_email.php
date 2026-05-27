<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Your Ticket</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f4f4f4; padding: 40px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" border="0" style="width: 600px; max-width: 600px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <tr>
                        <td height="8" style="background-color: #381059; font-size: 0; line-height: 0;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="padding: 30px 30px 20px 30px;">
                            <h1 style="margin: 0; color: #381059; font-size: 24px; font-weight: bold;">Booking Confirmed</h1>
                            <p style="margin: 10px 0 0; color: #555555; font-size: 16px;">
                                Hi <strong><?php echo html_escape($participants[0]->name); ?></strong>, your booking is confirmed!
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0 30px;">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td style="border-bottom: 1px solid #eeeeee;"></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 30px;">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td valign="top" width="60%" style="padding-right: 20px;">

                                        <div style="color: #888; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">Event</div>
                                        <div style="color: #333; font-size: 18px; font-weight: bold; margin-bottom: 20px; line-height: 1.4;">
                                            <?php echo html_escape($event->title); ?>
                                        </div>

                                        <div style="color: #888; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">Venue</div>
                                        <div style="color: #333; font-size: 14px; margin-bottom: 20px;">
                                            <?php echo html_escape($event->venue); ?>
                                        </div>

                                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td width="50%">
                                                    <div style="color: #888; font-size: 11px; font-weight: bold; text-transform: uppercase; margin-bottom: 5px;">Slot</div>
                                                    <div style="color: #333; font-size: 14px;"><?php echo html_escape($slot->slot_name); ?></div>
                                                </td>
                                                <td width="50%">
                                                    <div style="color: #888; font-size: 11px; font-weight: bold; text-transform: uppercase; margin-bottom: 5px;">Tickets</div>
                                                    <div style="color: #333; font-size: 14px;"><?php echo count($participants); ?> Person(s)</div>
                                                </td>
                                            </tr>
                                        </table>
                                        <div style="margin-top: 20px;">
                                            <div style="color: #888; font-size: 11px; font-weight: bold; text-transform: uppercase; margin-bottom: 5px;">Contact</div>
                                            <div style="color: #333; font-size: 14px;">
                                                <a href="mailto:<?php echo html_escape($participants[0]->email); ?>" style="color:#381059; text-decoration:none;"><?php echo html_escape($participants[0]->email); ?></a>
                                                <br>
                                                <?php echo html_escape($participants[0]->phone); ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td valign="top" width="40%">
                                        <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border: 1px solid #e0e0e0; border-radius: 8px; background-color: #fafafa;">
                                            <tr>
                                                <td align="center" style="padding: 20px; border-bottom: 1px dashed #cccccc;">
                                                    <div style="font-size: 42px; line-height: 1; font-weight: bold; color: #381059;"><?php echo date('d', strtotime($event->event_date)); ?></div>
                                                    <div style="font-size: 14px; font-weight: bold; color: #381059; text-transform: uppercase;"><?php echo date('F', strtotime($event->event_date)); ?></div>
                                                    <div style="font-size: 13px; color: #666; margin-top: 5px;"><?php echo date('h:i A', strtotime($slot->start_time)); ?></div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td align="center" style="padding: 20px;">
                                                    <div style="font-size: 11px; color: #888; font-weight: bold; margin-bottom: 5px;">BOOKING ID</div>
                                                    <div style="font-size: 16px; color: #333; font-weight: bold; margin-bottom: 15px;">#<?php echo $booking->id; ?></div>

                                                    <img src="cid:qr_code_image" alt="QR Code" width="120" height="120" style="display: block; border: 4px solid #ffffff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">

                                                    <div style="font-size: 11px; color: #999; margin-top: 10px;">Scan at entrance</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td align="center" style="background-color: #381059; padding: 8px; border-bottom-left-radius: 7px; border-bottom-right-radius: 7px;">
                                                    <div style="color: #ffffff; font-size: 12px; font-weight: bold; letter-spacing: 1px;">CONFIRMED</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <?php if (!empty($new_user_password)): ?>
                                <table width="600" cellpadding="0" cellspacing="0" border="0" style="margin-top: 20px; background-color: #e8f5e9; border: 1px solid #c8e6c9; border-radius: 8px;">
                                    <tr>
                                        <td style="padding: 15px;">
                                            <p style="margin: 0; color: #2e7d32; font-size: 14px; font-weight: bold;">
                                                🎉 An account has been created for you!
                                            </p>
                                            <p style="margin: 5px 0 0; color: #333; font-size: 13px;">
                                                You can use this account to download tickets and book faster next time.<br>
                                                <strong>Login:</strong> <?php echo html_escape($participants[0]->email); ?><br>
                                                <strong>Password:</strong> <?php echo $new_user_password; ?>
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="background-color: #333333; padding: 20px;">
                            <p style="margin: 0; color: #ffffff; font-size: 12px;">&copy; <?php echo date('Y'); ?> Oru Tea Sapdalama.</p>
                            <p style="margin: 5px 0 0; color: #999999; font-size: 11px;">Please show this ticket on your phone at the venue.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
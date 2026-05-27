<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Confirmation</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f4f4f4; padding: 40px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;background-color:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,0.1)">
                    <tr>
                        <td style="background-color:#381059;padding:20px;text-align:center;">
                            <h1 style="margin:0;color:#ffffff;font-size:24px;">Order Confirmed</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 30px 10px 30px;">
                            <p style="font-size:16px;color:#333;">
                                Hi <strong><?php echo html_escape($order->name); ?></strong>,
                            </p>
                            <p style="font-size:14px;color:#555;">
                                Thank you for your order! We have received it and are getting it ready.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 30px 20px 30px;">
                            <table width="100%" cellpadding="10" cellspacing="0" style="background:#f9f9f9;border:1px solid #eee;border-radius:4px">
                                <tr>
                                    <td><strong>Order ID:</strong> #<?php echo $order->id; ?></td>
                                    <td align="right"><strong>Date:</strong> <?php echo date('d M Y', strtotime($order->created_at)); ?></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 30px;">
                            <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;">
                                <thead>
                                    <tr style="border-bottom:2px solid #eee;">
                                        <th align="left" style="color:#555;">Item</th>
                                        <th align="center" style="color:#555;">Qty</th>
                                        <th align="right" style="color:#555;">Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                        <tr style="border-bottom:1px solid #eee;">
                                            <td style="color:#333;"><?php echo html_escape($item->product_name); ?></td>
                                            <td align="center" style="color:#333;"><?php echo $item->quantity; ?></td>
                                            <td align="right" style="color:#333;">
                                                ₹ <?php echo number_format($item->subtotal, 2); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0 30px;">
                            <table width="100%" cellpadding="8" cellspacing="0">
                                <tr>
                                    <td align="right"><strong>Subtotal:</strong></td>
                                    <td align="right">₹ <?php echo number_format($order->subtotal, 2); ?></td>
                                </tr>
                                <?php if (!empty($order->coupon_code)): ?>
                                    <tr>
                                        <td align="right">
                                            <strong>Coupon (<?php echo html_escape($order->coupon_code); ?>):</strong>
                                        </td>
                                        <td align="right" style="color:#28a745;">
                                            - ₹ <?php echo number_format($order->coupon_amount, 2); ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <tr>
                                    <td align="right"><strong>Delivery Charge:</strong></td>
                                    <td align="right">₹ <?php echo number_format($order->delivery_charge, 2); ?></td>
                                </tr>
                                <tr style="border-top:2px solid #eee;">
                                    <td align="right" style="padding-top:12px;">
                                        <strong>Total Amount:</strong>
                                    </td>
                                    <td align="right" style="padding-top:12px;font-size:18px;color:#4B2533;font-weight:bold;">
                                        ₹ <?php echo number_format($order->total_amount, 2); ?>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px;">
                            <h3 style="font-size:14px;color:#888;text-transform:uppercase;border-bottom:1px solid #eee;padding-bottom:5px;">
                                Shipping Address
                            </h3>
                            <p style="font-size:14px;color:#333;line-height:1.5;">
                                <?php echo html_escape($order->name); ?><br>
                                <?php echo html_escape($order->address); ?><br>
                                <?php echo html_escape($order->city); ?>,
                                <?php echo html_escape($order->state); ?> -
                                <?php echo html_escape($order->pincode); ?><br>
                                Phone: <?php echo html_escape($order->phone); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#333;padding:20px;text-align:center;color:#fff;font-size:12px;">
                            &copy; <?php echo date('Y'); ?> Oru Tea Sapdalama. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            margin: 25px;
            color: #000;
        }

        /* HEADER BAR */
        .header-bar {
            width: 100%;
            background: #008080;
            color: #fff;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .header-bar img {
            height: 45px;
            vertical-align: middle;
        }

        .header-bar span {
            font-size: 22px;
            font-weight: bold;
            margin-left: 10px;
            vertical-align: middle;
        }

        /* INVOICE TOP SECTION */
        h2 {
            margin: 0;
            padding: 0;
            font-size: 20px;
            color: #008080;
        }

        .invoice-meta td {
            padding: 3px 0;
        }

        /* TITLES */
        .section-title {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #008080;
            text-decoration: underline;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        .items th {
            background: #e0f2f2;
            border-bottom: 1px solid #b8dede;
            padding: 8px;
            font-size: 13px;
            text-transform: uppercase;
            color: #004d4d;
        }

        .items td {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }

        /* TOTALS SECTION */
        .totals {
            width: 35%;
            float: right;
            margin-top: 10px;
        }

        .totals td {
            padding: 6px 4px;
            font-size: 14px;
        }

        .label {
            font-weight: bold;
        }

        .grand-total td {
            font-size: 17px;
            font-weight: bold;
            color: #008080;
            border-top: 2px solid #008080;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
            line-height: 20px;
            color: #444;
        }

        .bottom-address {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #333;
        }
    </style>
</head>

<body>

    <!-- HEADER BAR WITH LOGO -->
    <div class="header-bar" style="text-align:center; margin-bottom:15px;">

        <!-- Logo -->
        <div class="header-logo" style="margin-bottom:8px;">
            <?php if (!empty($logo_base64)): ?>
                <img src="<?= $logo_base64 ?>"
                    style="width:150px; height:auto; display:inline-block;">
            <?php else: ?>
                <span style="color:#888; font-size:12px;">Logo Not Found</span>
            <?php endif; ?>
        </div>

        <!-- Header Title -->
        <div style="
        font-size:18px;
        font-weight:600;
        color: white;
        letter-spacing:0.5px;
        font-family:'Montserrat', sans-serif;
        text-align:center;
        ">
            Oru Tea Sapdalama — Invoice
        </div>

        <div style="
        font-size:13px;
        font-weight:600;
        color: white;
        letter-spacing:0.5px;
        font-family:'Montserrat', sans-serif;
        text-align:center;
        ">
            2nd Floor, Saradha Apartments, 78/42, 3rd Main Rd,<br>
            Gandhi Nagar, Adyar, Chennai – 600020
        </div>

    </div>

    <!-- INVOICE HEADING -->
    <table class="invoice-meta">
        <tr>
            <td>
                <h2>INVOICE #<?= $order->id ?></h2>
            </td>
            <td style="text-align:right;">
                <strong>Invoice Date:</strong> <?= date("F j, Y", strtotime($order->created_at)) ?><br>
                <strong>Status:</strong> <?= ucfirst($order->payment_status) ?> (Paid)
            </td>
        </tr>
    </table>

    <br><br>

    <!-- FROM / BILLING -->
    <table>
        <tr>
            <td style="width: 50%; vertical-align: top;">
                <div class="section-title">Invoice From:</div>
                <strong>Oru Tea Sapdalama</strong><br>
                2nd Floor, Saradha Apartments, 78/42,<br>
                3rd Main Rd, Gandhi Nagar, Adyar,<br>
                Chennai, Tamil Nadu 600020<br>
                <strong>Phone:</strong> 8939093259<br>
                <strong>Email:</strong> order@oruteasapadalama.com
            </td>

            <td style="width: 50%; vertical-align: top; text-align: right;">
                <div class="section-title">Billing To:</div>
                <?= $order->name ?><br>
                <?= nl2br($order->address) ?><br>
                <?= $order->city ?>, <?= $order->state ?> - <?= $order->pincode ?><br>
                <strong>Phone:</strong> <?= $order->phone ?><br>
                <strong>Email:</strong> <?= $order->email ?>
            </td>
        </tr>
    </table>

    <br><br>

    <!-- ITEMS TABLE -->
    <table class="items">
        <thead>
            <tr>
                <th style="text-align: left;">ITEM DESCRIPTION</th>
                <th style="text-align: right;">PRICE</th>
                <th style="text-align: right;">QUANTITY</th>
                <th style="text-align: right;">TOTAL</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= $item->product_name ?></td>
                    <td style="text-align:right;">₹ <?= number_format($item->price, 2) ?></td>
                    <td style="text-align:right;"><?= $item->quantity ?></td>
                    <td style="text-align:right;">₹ <?= number_format($item->subtotal, 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- TOTALS -->
    <table class="totals">
        <tr>
            <td class="label">Sub Total:</td>
            <td style="text-align:right;">₹ <?= number_format($order->total_amount, 2) ?></td>
        </tr>

        <tr class="grand-total">
            <td class="label">Grand Total:</td>
            <td style="text-align:right;">₹ <?= number_format($order->total_amount, 2) ?></td>
        </tr>
    </table>

    <div style="clear:both;"></div>
    <br><br>

    <!-- NOTES -->
    <div class="section-title">Notes</div>
    <ul style="line-height: 20px;">
        <li>Books once sold will not be exchanged or refunded.</li>
        <li>Orders take 3–5 business days for processing and shipping.</li>
        <li>For invoice queries, email order@oruteasapadalama.com.</li>
        <li>Thank you for your order!</li>
    </ul>
    <div class="footer">
        <strong>Thank You for Your Business!</strong><br>
        © <?= date('Y') ?> Oru Tea Sapdalama. All rights reserved.<br>
    </div>
</body>

</html>
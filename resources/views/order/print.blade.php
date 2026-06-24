<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Viewport helps on mobile, but not for actual printer page size -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shipping Label</title>

    <style>
        @page {
            size: 101.6mm 127mm portrait; /* Exact 4in x 5in */
            margin: 0;
        }

        @media print {
            html, body {
                margin: 0;
                padding: 0;
                width: 101.6mm;
                max-height: 130mm;
                background: white;
            }

            .print-button {
                display: none;
            }

            .label {
                margin: 0 auto;
                page-break-after: always;
            }
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background: #fff;
        }

        .label {
            width: 101.6mm;
            max-height: 130mm;
            padding: 12px;
            box-sizing: border-box;
            border: 1px dashed #333;
        }

        h3 {
            margin: 0 0 4px;
            font-size: 16px;
        }

        p {
            margin: 0 0 6px;
            font-size: 16px;
        }

        .address-block {
            margin-bottom: 14px;
        }

        .barcode {
            text-align: center;
            font-size: 16px;
            margin: 10px 0;
        }

        .claim-instructions {
            text-align: center;
            margin-top: 14px;
            font-size: 13px;
            line-height: 1.4;
            color: #333;
        }

        .claim-instructions img {
            max-width: 80px;
            margin: 8px auto;
            display: block;
        }

        .print-button {
            text-align: center;
            margin-top: 20px;
        }

        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 18px;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

    <div class="label">
        <div class="address-block">
            <h3>📤 ผู้ส่ง (From)</h3>
            <p>
                Jintai Shop<br>
                7 Ramkhamhaeng Soi 81/1<br>
                Huamark, Bangkapi, Bangkok 10240<br>
                📞 098-289-4869
            </p>
        </div>

        <div class="address-block">
            <h3>📥 ผู้รับ (To)</h3>
            <p>
                นายธนภัค จิรวัฒน์ชัย<br>
                123 หมู่บ้านสุขใจ ซอยสายไหม 32<br>
                เขตสายไหม กรุงเทพฯ 10220<br>
                📞 081-234-5678
            </p>
        </div>

        <div class="barcode">
            🚚 Order #: JT20250703001
        </div>

        <div class="claim-instructions">
            <p style="font-weight: bold; font-size: 16px; color: #d9534f;">กรุณาถ่าย VDO ตอนแกะพัสดุ</p>
            <p style="font-size: 12px;">(แบบต่อเนื่องไม่มีการตัดต่อ)</p>
            <img src="{{ asset('images/print/video-camera.png') }}" alt="Unboxing Instructions">
            <p style="font-size: 12px;">เพื่อเป็นหลักฐานการเคลมสินค้า หากไม่มีหลักฐาน</p>
            <p style="font-size: 12px;font-weight: bold; color: #d9534f;">ทางร้านขอสงวนสิทธิ์ในการเคลมสินค้าทุกกรณี</p>
        </div>
    </div>

    <div class="print-button">
        <button onclick="window.print()">🖨️ Print Label</button>
    </div>

</body>
</html>

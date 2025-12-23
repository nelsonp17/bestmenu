
<!DOCTYPE html>
<html
    lang="und"
    dir="auto"
    xmlns="http://www.w3.org/1999/xhtml"
    xmlns:v="urn:schemas-microsoft-com:vml"
    xmlns:o="urn:schemas-microsoft-com:office:office"
>
<head>
    <base href="https://unpkg.com/boxicons@2.1.4/css/" />
    <link
        href="css/boxicons.min.css"
        rel="stylesheet"
    />
    <title>Factura - La Cocina de María</title>
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .header {
            background: #1772ff;
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }

        .logo {
            margin-bottom: 15px;
        }

        .content {
            padding: 30px;
            color: #333;
        }

        .invoice-details {
            border: 1px solid #ddd;
            padding: 20px;
            margin: 20px 0;
            border-radius: 6px;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .invoice-table th,
        .invoice-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .invoice-table th {
            background-color: #f8f8f8;
        }

        .total-row {
            font-weight: bold;
            background-color: #fff5eb;
        }

        .button {
            display: inline-block;
            padding: 12px 30px;
            background: #1772ff;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            margin: 20px 0;
            transition: background 0.3s ease;
        }

        .footer {
            background: #333;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 0 0 8px 8px;
        }
    </style>
</head>
<body>
<div class="email-container">
    <div class="header">
        <div class="logo">
            <svg
                width="100"
                height="100"
                viewBox="0 0 100 100"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink"
            >
                <rect
                    width="100"
                    height="100"
                    fill="url(#pattern0_871_5)"
                />
                <defs>
                    <pattern
                        id="pattern0_871_5"
                        patternContentUnits="objectBoundingBox"
                        width="1"
                        height="1"
                    >
                        <use
                            xlink:href="#image0_871_5"
                            transform="scale(0.00151515)"
                        />
                    </pattern>
                    <image
                        id="image0_871_5"
                        width="660"
                        height="660"
                        xlink:href="data:image/png;base64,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"
                    />
                </defs>
            </svg>
        </div>
        <h1>[Nombre Comercial del Restaurante]</h1>
    </div>

    <div class="content">
        <h2>Estimado [Nombre del Cliente]</h2>
        <p>Gracias por visitarnos. Adjuntamos a este email su factura.</p>

        <div class="invoice-details animate">
            <p><strong>Factura:</strong> #F-2024-001</p>
            <p><strong>Fecha:</strong> [DD/MM/YYYY]</p>
            <p><strong>Mesa:</strong> [Número de Mesa]</p>
            <p><strong>Camarero:</strong> [Nombre del Mesero]</p>
        </div>

        <table class="invoice-table animate">
            <thead>
            <tr>
                <th>Cantidad</th>
                <th>Descripción</th>
                <th>Precio Unit.</th>
                <th>Total</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>2</td>
                <td>Salmón a la parrilla</td>
                <td>$24,99</td>
                <td>$49,98</td>
            </tr>
            <tr>
                <td>1</td>
                <td>Risotto de hongos</td>
                <td>$19,99</td>
                <td>$19,99</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Agua mineral</td>
                <td>$2,50</td>
                <td>$7,50</td>
            </tr>
            <tr class="total-row">
                <td colspan="3">Subtotal</td>
                <td>$77,47</td>
            </tr>
            <tr class="total-row">
                <td colspan="3">IVA (16%)</td>
                <td>$12,40</td>
            </tr>
            <tr class="total-row">
                <td colspan="3">Descuento (5%)</td>
                <td>-$3,88</td>
            </tr>
            <tr class="total-row">
                <td colspan="3">Total</td>
                <td>$85,99</td>
            </tr>
            </tbody>
        </table>

        <a
            href="https://lacocinademaria.com/pagar-factura"
            class="button"
        >Ver Documento</a
        >

        <p>Para cualquier aclaración, no dude en contactarnos.</p>
    </div>

    <div class="footer">
        <p>[Nombre Comercial del Restaurante]</p>
        <p>Av. Principal #123, Ciudad</p>
        <p>Tel: (555) 123-4567</p>
    </div>
</div>
</body>
</html>

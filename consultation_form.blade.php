<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Consultation Form</title>

    <style>
        @page {
            size: 8.5in 13in;
            margin: 0.5in;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            margin: 0;
            padding: 0;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
            word-wrap: break-word;
        }

        .title-row td {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            text-transform: uppercase;
            padding: 10px;
        }

        .section-header {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            text-transform: uppercase;
        }

        .column-label {
            text-align: center;
            font-weight: bold;
            font-size: 14px;
        }

        .field-container {
            display: flex;
            align-items: flex-end;
            margin-bottom: 5px;
        }

        .label-text { font-size: 15px; margin-right: 8px; white-space: nowrap; font-weight: bold; }

        .underline-fill {
            flex-grow: 1;
            border-bottom: 1px solid #000;
            min-height: 18px;
        }

        .expandable-cell {

            min-height: 8in; 
            display: block;
        }

        @media print {
            body { -webkit-print-color-adjust: exact; }
            
         
            thead { display: table-row-group; } 

            tr { page-break-inside: auto; }
            td { page-break-inside: avoid; }
        }
    </style>
</head>

<body>

<table>
    <tr>
        <td style="width: 12%; text-align: center;">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" width="55">
        </td>
        <td style="font-size: 11px;">Reference No.: BatStateU-FO-HSD-08</td>
        <td style="font-size: 11px;">Effectivity Date: May 18, 2022</td>
        <td style="font-size: 11px;">Revision No.: 01</td>
    </tr>
    <tr class="title-row">
        <td colspan="4">MEDICAL CONSULTATION FORM</td>
    </tr>
</table>

<table style="border-top: none;">
    <tr>
        <td colspan="4" style="border-bottom: none;">
            <div style="display:flex; gap:20px;">
                <div class="field-container" style="flex:2;">
                    <span class="label-text">Name:</span>
                    <div class="underline-fill"></div>
                </div>
                <div class="field-container" style="flex:1;">
                    <span class="label-text">Program/Office:</span>
                    <div class="underline-fill"></div>
                </div>
            </div>
        </td>
    </tr>
    <tr>
        <td colspan="4" style="border-top: none;">
            <div class="field-container">
                <span class="label-text">Address:</span>
                <div class="underline-fill"></div>
            </div>
        </td>
    </tr>
</table>

<table>
    <colgroup>
        <col style="width:10%;">
        <col style="width:40%;">
        <col style="width:10%;">
        <col style="width:40%;">
    </colgroup>

    <tbody>
        <tr>
            <td colspan="2" class="section-header">NURSE'S NOTES</td>
            <td colspan="2" class="section-header">DOCTOR'S NOTES</td>
        </tr>
        <tr>
            <td class="column-label">Date</td>
            <td class="column-label">Notes</td>
            <td class="column-label">Date</td>
            <td class="column-label">Notes</td>
        </tr>

        <tr>
            <td></td> <td>
                <div class="expandable-cell">
                    </div>
            </td>
            <td></td> <td></td> </tr>
    </tbody>
</table>

</body>
</html>
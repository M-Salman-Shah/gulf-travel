<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visa-Portal-Invoice-{{$invoice->id}}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: small;
            margin: 0;
            padding: 0;
            background-color: #fff
        }

        .container {
            width: 100%;
            max-width: 1000px;
            margin: auto;
            padding: 0 ;
        }

        .header-img, .footer-img {
            width: 100%;
            display: block;
            margin: 20px auto;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        .mt-4 {
            margin-top: 1.5rem;
        }

        .mt-5 {
            margin-top: 3rem;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        .w-100 {
            width: 100%;
        }

        .d-flex {
            display: flex;
        }

        .border-light-subtle {
            border-color: #e0d9ce;
        }

        .rounded {
            border-radius: 5px;
        }

        .border-dark {
            border-color: #000;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 3rem;
        }

        .table-bordered th, .table-bordered td {
            border: 1px solid #000;
            padding: 8px;
        }

        .table-dark th {
            background-color: #343a40;
            color: #fff;
        }

        .opacity-0 {
            opacity: 0;
        }

        .col-50 {
            float: left;
            width: 50%;
        }

        .col-33 {
            float: left;
            width: 33.333333%;
        }

        .clearfix {
            clear: both;
        }
    </style>
</head>
<body>

<div class="container">
    <div style="width: 300px; margin: auto;">
        <img src="data:image/jpg;base64,<?=base64_encode(file_get_contents(public_path('theme/logo-mdc.jpg')))?>"
             style="width: 300px;" alt="logo">
    </div>
    <div class="mt-4">
        <div class="col-50">
            <p><b>Invoice No: </b>{{$prefix . $invoice->id}}</p>
            <p><b>Invoice Date: </b>{{date('d-m-Y',strtotime($invoice->invoice_date))}}</p>
        </div>
        <div class="col-50">
            <p class="text-right"><b>Total Due: {{$invoice->total_amount}} AED</b></p>
        </div>
    </div>
    <div class="clearfix">
        <h1 style="margin-top: 15px;" class="text-center"><b>INVOICE</b></h1>
    </div>
    <div style="border: 4px solid #e0d9ce;" class="rounded border-light-subtle"></div>
    <div class="mt-3 .clearfix">
        <div class="col-50">
            <p class="mb-0"><b>Bill to:</b> {{$invoice->travelAgency?->name}}</p>
        </div>
        <div class="col-50 text-right">
            <p class="mb-0">301-5, AL BABTEIN BUILDING</p>
            <p>26TH st, AL KHABISI DUBAI.UAE</p>
            <p>TELL: 042-544-511</p>
        </div>
    </div>
    <div class="clearfix">
        <p class="mb-0 pb-2 px-4"><b>Client Name:</b> {{$invoice->client?->name}}</p>
        <p class="mb-0 pb-2 px-4"><b>CLIENT Passport #:</b> {{$invoice->client?->passport}}</p>
    </div>
    <div>
        <table class="table table-bordered text-center border-dark">
            <thead>
            <tr class="table-dark">
                <th>#</th>
                <th>Payment mode</th>
                <th>Date</th>
                <th>Amount</th>
            </tr>
            </thead>
            <tbody>

            <?php $totalAmount = 0; $p = 0 ?>
            @foreach($invoice->payments as $payment)
                    <?php $totalAmount += $payment->amount; $p++ ?>

                <tr>
                    <td>P-{{ $p }}</td>
                    <td>{{ $payment->paymentMode->mode }}</td>
                    <td>{{ date('d-m-Y',strtotime($payment->created_at))}}</td>
                    <td>{{ $payment->amount }} </td>
                </tr>
            @endforeach

            <tr>
                <td class="border-1 pt-3 text-left" colspan="3"> Sub-total :</td>
                <td class="border-1 pt-3 "> {{ $totalAmount }} </td>
            </tr>
            <tr>
                <td class="border-1 pt-3 text-left" colspan="3"> Tax :</td>
                <td class="border-1 pt-3 "> 0</td>
            </tr>
            <tr>
                <td class="border-1 pt-3 text-left" colspan="3"><b>Balance:</b></td>
                <td class="border-1 pt-3">{{$invoice->total_amount - $totalAmount }}</td>
            </tr>
            </tbody>
        </table>
    </div>
    <br>
    <br>
    <br>
    <br>
    <footer class="mt-5">
        <div class="col-33">
            <hr>
            <p class="text-center">Accountant</p>
        </div>
        <div class="col-33 opacity-0">blank</div>
        <div class="col-33">
            <div style="width: 125px; margin: auto;">
                <img class="w-100"
                     src="data:image/jpg;base64,<?=base64_encode(file_get_contents(public_path('theme/logo-mdc.jpg')))?>"
                     alt="mcd-image">
            </div>
        </div>
    </footer>
</div>
</body>
</html>

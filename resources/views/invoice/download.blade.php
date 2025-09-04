<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gulf-Travel-Invoice-{{$invoice->id}}</title>
    <style>
        html, body {
            height : 100%;
        }

        .container {
            width     : calc(100% - 20px);
            margin    : 0 auto;
            max-width : 1000px;
        }

        body {
            font-family      : Arial, sans-serif;
            font-size        : small;
            margin           : 0;
            padding          : 0;
            background-color : #fff
        }

        .header-img, .footer-img {
            width   : 100%;
            display : block;
            margin  : 20px auto;
        }

        .text-center {
            text-align : center;
        }

        .text-right {
            text-align : right;
        }

        .text-left {
            text-align : left;
        }

        .mt-3 {
            margin-top : 1rem;
        }

        .mt-4 {
            margin-top : 1.5rem;
        }

        .mt-5 {
            margin-top : 3rem;
        }

        .mb-0 {
            margin-bottom : 0;
        }

        .w-100 {
            width : 100%;
        }

        .d-flex {
            display : flex;
        }

        .border-light-subtle {
            border-color : #e0d9ce;
        }

        .rounded {
            border-radius : 5px;
        }

        .border-dark {
            border-color : #000;
        }

        .table {
            width           : 100%;
            border-collapse : collapse;
            margin-top      : 1rem;
        }

        .table th, .table td {
            border  : 1px solid #000;
            padding : 8px;
        }

        .table-dark th {
            background-color : #343a40;
            color            : #fff;
        }

        .table-content th, .table-content td {
            text-align : left;
            padding    : 5px 15px 5px 1px;
        }

        .opacity-0 {
            opacity : 0;
        }

        .col-50 {
            float : left;
            width : 50%;
        }

        .col-33 {
            float : left;
            width : 33.333333%;
        }

        .clearfix {
            clear : both;
        }

        .signature-container {
            margin-bottom : 15px;
            width         : 150px;
            position      : relative;
            z-index       : 2;
        }

        .stamp-container {
            margin-bottom : 15px;
            width         : 150px;
            position      : absolute;
            top           : 20px;
            left          : 10px;
            z-index       : 1;
        }

        .signature-area {
            position : relative;
            height   : 65px;
        }

        body {
            margin      : 0;
            font-family : Arial, sans-serif;
            font-size   : small;
        }

        header {
            position    : fixed;
            top         : -80px;
            left        : 0px;
            right       : 0px;
            height      : 50px;
            text-align  : center;
            line-height : 35px;
        }

        @page {
            margin : 40px 25px 25px 25px; /* 60px reserved for footer */
        }

        footer {
            position    : fixed;
            bottom      : -30px; /* adjust based on footer height */
            left        : 0;
            right       : 0;
            height      : 40px;

            text-align  : center;
            font-size   : 12px;
            color       : #555;
            border-top  : 1px solid #ddd;
            padding-top : 5px;
            background  : #f8f9fa;
        }

        .download-btn {
            display          : inline-block;
            background-color : #17a2b8;
            color            : #fff;
            font-size        : 14px; /* medium size */
            font-family      : Arial, sans-serif;
            padding          : 6px 12px; /* medium padding */
            margin           : 6px;
            border           : 1px solid #17a2b8;
            border-radius    : 4px;
            text-decoration  : none;
        }

        .download-btn:hover {
            background-color : #138496;
            border-color     : #117a8b;
        }
    </style>
</head>
<body>

<header>
    <!-- Optional header content -->
</header>

<footer>
    <strong>Email:</strong> {{ $traveler->email }} |
    <strong>Tel:</strong> {{ $traveler->contact_no }} |
    <strong>Website:</strong> {{ $traveler->website }}
</footer>

<main>
    <div class="container">
        <div style="width: 200px; margin: auto;">
            @if(!empty($logo))
                <img src="{{$logo}}" style="width: 200px; max-height: 100px;" alt="">
            @endif
        </div>
        <div>
            <div class="col-50">
                <table class="table-content">
                    <tr>
                        <th>Invoice No:</th>
                        <td class="p-5_30">{{$prefix . $invoice->id}}</td>
                    </tr>
                    <tr>
                        <th>Invoice Date:</th>
                        <td class="p-5_30">{{date('d-m-Y',strtotime($invoice->invoice_date))}}</td>
                    </tr>
                </table>
            </div>
            <div class="col-50">
                <p class="text-right"><b>Total Due: </b>@currency($invoice->total_amount)</p>
            </div>
        </div>
        <div class="clearfix">
            <h1 class="text-center"><b>INVOICE</b></h1>
        </div>
        <div style="border: 4px solid #e0d9ce;" class="rounded border-light-subtle"></div>
        <div class="mt-3 .clearfix">
            <div class="col-50">
                <table class="table-content">
                    <tr>
                        <th>Bill to:</th>
                        <td class="p-5_30">{{$invoice->travelAgency?->name}}</td>
                    </tr>
                    <tr>
                        <th>Client Name:</th>
                        <td class="p-5_30">{{$invoice->client?->name}}</td>
                    </tr>
                    <tr>
                        <th>CLIENT Passport #:</th>
                        <td class="p-5_30">{{$invoice->client?->passport}}</td>
                    </tr>
                </table>
            </div>
            <div class="col-50">
            </div>
        </div>
        <div class="clearfix">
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
                    <td class="border-1 pt-3 text-left" colspan="3"> VAT :</td>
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
        <div>
            <div class="col-33">
                <div class="signature-area">
                    <div class="stamp-container">
                        @if(!empty($stamp))
                            <img class="w-100" src="{{$stamp}}" alt="stamp-image">
                        @endif
                    </div>
                    <div class="signature-container">
                        @if(!empty($signature))
                            <img class="w-100" src="{{$signature}}" alt="signature-image">
                        @endif
                    </div>
                </div>
                <hr>
                <p class="text-center">{{$invoice->user?->name}}</p>
            </div>
            <div class="col-33 opacity-0">blank</div>
            <div class="col-33">
                <div class="mb-0" style="max-width: 250px; line-height: 1.7">{{$traveler->address}}</div>
            </div>
        </div>

        @if($downloadBtn)
            <div class="clearfix text-center">
                <a href="{{ route('downloadInvoice', ['invoice_id' => $invoice->id]) }}" class="download-btn">Download PDF</a>
            </div>
        @endif
    </div>
</main>

</body>
</html>

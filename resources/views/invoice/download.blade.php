<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visa-Portal-Invoice-{{$invoice->id}}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }
        .container {
            width: 100%;
            max-width: 800px;
            margin: auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #000;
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
        .mt-4 { margin-top: 1.5rem; }
        .mt-5 { margin-top: 3rem; }
        .mb-0 { margin-bottom: 0; }
        .w-100 { width: 100%; }
        .d-flex {
            display: flex;
            /*justify-content: space-between;*/
        }
        .border-light-subtle {
            border-color: #e0d9ce;
        }
        .rounded {
            border-radius: 5px;
        }
        .border-dark { border-color: #000; }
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
    </style>
</head>
<body>

<div class="container">
    <div style="width: 400px; margin: auto;">
        <img src="data:image/jpg;base64,<?=base64_encode(file_get_contents(public_path('theme/logo-mdc.jpg')))?>"
             style="width: 300px;" alt="logo">



{{--        <img src="{{ asset('theme/logo-mdc.jpg') }}" alt="Example Image" style="width: 300px;">--}}
{{--        <img class="header-img" src="{{url("theme/logo-mdc.jpg1")}}" alt="mcd-image">--}}
    </div>

    <div class="mt-4 d-flex">
        <div class="left text-left">
            <p class="mb-0">DATE OF PAYMENT:</p>
            <p class="mb-0">{{$invoice->invoice_date}}</p>
        </div>
        <div style="margin-right: 4px;" class="d-flex">
            <div class="1 text-center">
                <p class="mb-0"><b>TOTAL DUE:</b></p>
                <p class="mb-0"><b>{{$invoice->total_amount}} AED</b></p>
            </div>
            <div class="opacity-0 text-center">
                <p class="mb-0"><b>TOTAL DUE:</b></p>
                <p class="mb-0"><b>{{$invoice->total_amount}} AED</b></p>
            </div>
        </div>
    </div>
    <h1 style="margin-top: -15px;" class="text-center"><b>INVOICE</b></h1>
    <div style="border: 4px solid #e0d9ce;" class="rounded border-light-subtle"></div>
    <div class="d-flex mt-3">
        <div class="left text-left">
            <p class="mb-0">Bill to:</p>
            <p class="mb-0">{{$invoice->travelAgency?->name}}</p>
        </div>
        <div class="right text-center">
            <p class="mb-0">301-5, AL BABTEIN BUILDING</p>
            <p>26TH st, AL KHABISI DUBAI.UAE</p>
            <p>TELL: 042-544-511</p>
        </div>
    </div>
    <div>
        <p class="mb-0">CLIENT PASPORT #:</p>
        <p class="pb-2 px-4">{{$invoice->client?->passport}}</p>
    </div>
    <div>
        <table class="table table-bordered text-center border-dark">
            <thead>
            <tr class="table-dark">
                <th>Client name</th>
                <th>Payment mode</th>
                <th></th>
                <th>Date</th>
                <th>Amount</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>{{$invoice->client?->name}}</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>

                <?php $totalAmount = 0 ; $p = 0 ?>
                @foreach($invoice->payments as $payment)
                        <?php $totalAmount += $payment->amount; $p++ ?>

                <tr>
                    <td></td>
                    <td>  {{ $payment->payment_mode }}</td>
                    <td>P-{{ $p }}</td>
                    <td>{{$invoice->invoice_date}}</td>
                    <td>   {{ $payment->amount }} </td>
                </tr>
                @endforeach

            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr class="border-0">
                <td class="border-0 opacity-0"></td>
                <td class="border-0 opacity-0"></td>
                <td class="border-0 opacity-0"></td>
                <td class="border-1 pt-3">
                    <p>Sub-total :</p>
                    <p>Tax :</p>
                </td>
                <td class="border-1 pt-3">
                    <p>{{ $totalAmount }}</p>
                    <p>0</p>
                </td>
            </tr>
            <tr class="border-0">
                <td class="border-0 opacity-0"></td>
                <td class="border-0 opacity-0"></td>
                <td class="border-0 opacity-0"></td>
                <td class="border-1 pt-3">
                    <p><b>BALANCE:</b></p>
                </td>
                <td class="border-1 pt-3">
                    <p>{{$invoice->total_amount - $totalAmount }}</p>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
    <!-- Footer Image -->
    <footer class="row mt-5">
        <div class="col-md-3 mt-5">
            <svg id="dashboard" xmlns="http://www.w3.org/2000/svg" width="16.025" height="16.025" viewBox="0 0 16.025 16.025">
                <g id="Group_2301" data-name="Group 2301" transform="translate(8.638)">
                    <g id="Group_2300" data-name="Group 2300">
                        <path id="Path_911" data-name="Path 911" d="M280.883,0H278.5A2.507,2.507,0,0,0,276,2.5V4.883a2.507,2.507,0,0,0,2.5,2.5h2.379a2.507,2.507,0,0,0,2.5-2.5V2.5A2.507,2.507,0,0,0,280.883,0Zm1.252,4.883a1.253,1.253,0,0,1-1.252,1.252H278.5a1.253,1.253,0,0,1-1.252-1.252V2.5A1.253,1.253,0,0,1,278.5,1.252h2.379A1.253,1.253,0,0,1,282.134,2.5Z" transform="translate(-276)" fill="#94c0d4"/>
                    </g>
                </g>
                <g id="Group_2303" data-name="Group 2303">
                    <g id="Group_2302" data-name="Group 2302">
                        <path id="Path_912" data-name="Path 912" d="M4.883,0H2.5A2.507,2.507,0,0,0,0,2.5V4.883a2.507,2.507,0,0,0,2.5,2.5H4.883a2.507,2.507,0,0,0,2.5-2.5V2.5A2.507,2.507,0,0,0,4.883,0ZM6.135,4.883A1.253,1.253,0,0,1,4.883,6.135H2.5A1.253,1.253,0,0,1,1.252,4.883V2.5A1.253,1.253,0,0,1,2.5,1.252H4.883A1.253,1.253,0,0,1,6.135,2.5Z" fill="#94c0d4"/>
                    </g>
                </g>
                <g id="Group_2305" data-name="Group 2305" transform="translate(0 8.638)">
                    <g id="Group_2304" data-name="Group 2304">
                        <path id="Path_913" data-name="Path 913" d="M4.883,276H2.5A2.507,2.507,0,0,0,0,278.5v2.379a2.507,2.507,0,0,0,2.5,2.5H4.883a2.507,2.507,0,0,0,2.5-2.5V278.5A2.507,2.507,0,0,0,4.883,276Zm1.252,4.883a1.253,1.253,0,0,1-1.252,1.252H2.5a1.253,1.253,0,0,1-1.252-1.252V278.5A1.253,1.253,0,0,1,2.5,277.252H4.883A1.253,1.253,0,0,1,6.135,278.5Z" transform="translate(0 -276)" fill="#94c0d4"/>
                    </g>
                </g>
                <g id="Group_2307" data-name="Group 2307" transform="translate(8.638 8.638)">
                    <g id="Group_2306" data-name="Group 2306">
                        <path id="Path_914" data-name="Path 914" d="M282.76,280.257a.626.626,0,0,0-.626.626,1.253,1.253,0,0,1-1.252,1.252H278.5a1.253,1.253,0,0,1-1.252-1.252V278.5a1.253,1.253,0,0,1,1.252-1.252h2.379a1.253,1.253,0,0,1,1.148.751.626.626,0,0,0,1.147-.5,2.5,2.5,0,0,0-2.295-1.5H278.5a2.507,2.507,0,0,0-2.5,2.5v2.379a2.507,2.507,0,0,0,2.5,2.5h2.379a2.507,2.507,0,0,0,2.5-2.5A.626.626,0,0,0,282.76,280.257Z" transform="translate(-276 -276)" fill="#94c0d4"/>
                    </g>
                </g>
            </svg>

            <div style="width: 240px; margin: auto;">

                <div class="svg-container text-center mt-5">
                    <svg width="100" height="100" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="40" stroke="black" stroke-width="3" fill="red" />
                    </svg>
                </div>
{{--                <img class="footer-img" src="{{url("theme/logo-mdc.jpg1")}}" alt="mcd-image">--}}
            </div>
        </div>
    </footer>
</div>
</body>
</html>

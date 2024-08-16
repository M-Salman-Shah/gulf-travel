<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visa-Portal-Invoice-{{$invoice->id}}</title>
    <!-- Bootstrap core CSS -->
    <link href="{!! url('assets/bootstrap/css/bootstrap.min.css') !!}" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link rel="stylesheet" href="{{url('assets/css/web.css')}}">
</head>
<body>
<div class="container">
    <div style="width: 400px; margin: auto;">
{{--        <img src="{{ storage_path('app/public/path/to/your/image.jpg') }}" alt="Image">--}}
{{--        <img src="{{ asset('theme/logo-mdc.jpg') }}" alt="Example Image" style="width: 300px;">--}}

        <img class="my-5 w-100" src="{{url("theme/logo-mdc.jpg")}}" alt="mcd-image">
    </div>

    <div class="mt-4 d-flex justify-content-between">
        <div class="left">
            <p class="mb-0">DATE OF PAYMENT:</p>
            <p class="mb-0">{{$invoice->invoice_date}}</p>
        </div>
        <div style="margin-right: 4px;" class="d-flex">
            <div class="1">
                <p class="mb-0 text-center"><b>TOTAL DUE:</b></p>
                <p class="mb-0 text-center"><b>{{$invoice->total_amount}} AED</b></p>
            </div>
            <div class="opacity-0">
                <p class="mb-0 text-center"><b>TOTAL DUE:</b></p>
                <p class="mb-0 text-center"><b>{{$invoice->total_amount}} AED</b></p>
            </div>
        </div>
    </div>
    <h1 style="margin-top: -15px;" class="h1 mb-0 text-center"><b>INVOICE</b></h1>
    <div style="border: 4px solid #e0d9ce;" class="rounded border-light-subtle"></div>
    <div class="d-flex justify-content-between mt-3">
        <div class="left">
            <p class="mb-0">Bill to:</p>
            <p class="mb-0">{{$invoice->travelAgency?->name}}</p>
        </div>
        <div class="right text-black text-center">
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
        <table class="table table-bordered text-center mt-5 border-dark">
            <thead>
            <tr class="table-dark ">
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

                <?php $totalAmount = 0 ;       $p=0 ?>
                @foreach($invoice->payments as $payment)

                    <tr>
                            <?php $totalAmount += $payment->amount ;         $p++ ?>
                        <td></td>
                        <td>  {{ $payment->payment_mode_id }}</td>
                        <td>P-{{ $p }}</td>
                        <td>{{$invoice->invoice_date}}</td>
                        <td>   {{ $payment->amount }} </td>
                    <tr>
                @endforeach

            <tr>
                <td class="opacity-0">1</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr class="border-0">
                <td class="border-0 opacity-0"></td>
                <td class="border-0 opacity-0"></td>
                <td class="border-0 opacity-0"></td>
                <td class="border-1 border-end-0 pt-3">
                    <p>Sub-total :</p>
                    <p>Tax :</p>
                </td>
                <td class="border-1 border-start-0 pt-3">
                    <p>{{ $totalAmount }}</p>
                    <p>0</p>
                </td>
            </tr>
            <tr class="border-0">
                <td class="border-0 opacity-0"></td>
                <td class="border-0 opacity-0"></td>
                <td class="border-0 opacity-0"></td>
                <td class="border-1 border-end-0 pt-3">
                    <p><b>BALANCE:</b></p>
                </td>
                <td class="border-1 border-start-0 pt-3">
                    <p>{{$invoice->total_amount - $totalAmount }}</p>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
    <!-- Footer Image -->
    <footer class="row justify-content-end mt-5">
        <div class="col-md-3 mt-5">
            <div style="width: 240px; margin: auto;">
                <img class="mt-5 w-100" src="{{url("theme/logo-mdc.jpg")}}" alt="mcd-image">
            </div>
        </div>
    </footer>
</div>
</body>
</html>

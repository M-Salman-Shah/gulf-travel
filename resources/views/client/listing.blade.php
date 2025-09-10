@foreach ($clients as $client)
    <tr>
        <td>{{$loop->index+1}}</td>
        <td>
            <b>Name: </b>
            {{$client->name}} <br>

            <b>F Name: </b>
            {{$client->father_name}} <br>

            <b>ID Card: </b>
            {{$client->id_card}} <br>

            <b>Gender: </b>
            {{$client->gender}} <br>

            <b>D.O.B: </b>
            {{$client->dob}} <br>

            <b>Service Type:</b>
            {{ $client->serviceType?->name ?? '' }}
        </td>
        <td>
            <b>Passport: </b>
            {{$client->passport}} <br>

            <b>Company: </b>
            {{$client->company?->name}} <br>

            <b>Email: </b>
            {{$client->email}} <br>

            <b>Phone: </b>
            {{$client->phone}} <br>

            <b>Visa Expiry Date: </b>
            {{$client->visa_expiry_date}}
        </td>

        <td>
            <b>Sales Person: </b>
            {{$client->user?->name}} <br>

            <b>Travel Agency: </b>
            {{$client->travelAgency?->name}} <br>

            <b class="text-danger">Payment Summary: </b><br>
            <b>Total Invoice:</b> {{number_format($client->invoices->sum('total_amount'), 2)}} AED<br>
            <b>Total Paid:</b> {{number_format($client->invoices->sum(function($invoice) { return $invoice->payments->sum('amount'); }), 2)}}AED<br>
            <b>Due Payment:</b> {{number_format($client->due_payment, 2)}} AED
        </td>

        <td>
                                        <div class="container">
                                            <div class="row">
                                                <div class="col">

                                                    @can("invoice.create")
                                                        <a href="{{route("invoice.create",["client_id"=>$client->id])}}"
                                                           class="btn btn-primary btn-sm rounded-pill w-100 mt-2">
                                                            Generate Invoice
                                                        </a>
                                                    @endcan
{{--                                                     2nd item--}}
                                                    <a href="https://wa.me/{{preg_replace('/[^0-9]/', '', $client->phone)}}?text={{ urlencode("Dear {$client->name},\n\nThis is a friendly reminder regarding your outstanding payment with our company. According to our records:\n\nTotal Invoice Amount: " . number_format($client->invoices->sum('total_amount'), 2) . " AED\nTotal Amount Paid: " . number_format($client->invoices->sum(function($invoice) { return $invoice->payments->sum('amount'); }), 2) . " AED\nOutstanding Balance: " . number_format($client->due_payment, 2) . " AED\n\nTo maintain our excellent service and avoid any inconvenience, we kindly request you to settle this payment at your earliest convenience.\n\nYou can make the payment through any of the following methods:\n- Bank Transfer\n- Cash Payment at our office\n- Online Payment\n\nIf you have any questions or need assistance, please don't hesitate to contact us:\nPhone: 042-544-511\nEmail: info@yourcompany.com\n\nThank you for your prompt attention to this matter.\n\nBest regards,\nYour Company Name") }}"
                                                       target="_blank"
                                                       class="btn btn-info btn-sm rounded-pill w-100 mt-2">
                                                        <i class="fab fa-whatsapp"></i> WhatsApp
                                                    </a>
{{--                                                     3rd item--}}
                                                    <button
                                                        class="btn btn-danger btn-sm rounded-pill w-100  mt-2 delete-client-btn"
                                                        data-id="{{$client->id}}">
                                                        Delete
                                                    </button>
                                                </div>

{{--                                                     4th item--}}
                                                    <div class="col">
                                                    <a href="{{route("clientDetails",["id"=>$client->id])}}"
                                                       class="btn btn-dark btn-sm rounded-pill w-100 mt-2">
                                                        Documents
                                                    </a>
{{--                                                     5th item--}}
                                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $client->email }}&su=Payment%20Reminder&body={{ urlencode(view('client.email_template', ['client' => $client])->render()) }}"
                                                       target="_blank"
                                                       class="btn btn-success btn-sm rounded-pill w-100 mt-2">
                                                        <i class="fas fa-envelope"></i> Email
                                                    </a>
{{--                                                     6th item--}}
                                                    <button
                                                        class="btn btn-warning btn-sm rounded-pill w-100 edit-client-btn mt-2"
                                                        data-id="{{$client->id}}">
                                                        Edit
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col">
{{--                                                     7th item--}}
                                                    @if($client->due_payment > 0)
                                                        <a href="{{ route('client.due.payment.template', ['id' => $client->id]) }}"
                                                           target="_blank"
                                                           class="btn btn-warning btn-sm rounded-pill w-100 mt-2">
                                                            <i class="fas fa-file-invoice-dollar"></i> Due Payment Template
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>

    </tr>
@endforeach

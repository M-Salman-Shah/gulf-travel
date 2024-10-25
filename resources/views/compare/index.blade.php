@extends('layouts.web-master')
@section('title','Compare')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Compare</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover table-bordered">
                    <thead>
                    <tr>
                        <th class="align-content-center"> Sr # </th>
                        <th class="align-content-center"> Date </th>
                        <th class="align-content-center"> Payments </th>
                        <th class="align-content-center"> Received Amounts </th>
                        <th class="align-content-center"> Difference </th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach($dailyTotals as $total)
                            @php $difference = ($total->total_payments ?? 0) - ($total->total_received ?? 0); @endphp
                            <tr>
                                <td>{{ $loop->index+1 }}</td>
                                <td>{{ $total->date }}</td>
                                <td>{{ $total->total_payments ?? 0 }}</td>
                                <td>{{ $total->total_received ?? 0 }}</td>
                                <td class="text-white @if($difference > 0) bg-danger @elseif($difference < 0) bg-success @else bg-secondary @endif">
                                    {{ $difference }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $dailyTotals->links() }}
            </div>
        </div>
    </div>
@endsection

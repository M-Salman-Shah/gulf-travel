@extends('layouts.web-master')
@section('title','Compare')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Compare</h5>
            </div>
            <div class="container my-3">
                <form id="searchForm" class="row g-3 align-items-end" action="{{ route('compare') }}">
                    <div class="col-md-4">
                        <label for="compareDateRange" class="form-label">Date (Range):</label>
                        <div id="compareDateRange"
                             class="form-control d-flex align-items-center justify-content-between"
                             style="cursor: pointer; padding: 5px 10px;">
                            <i class="fa fa-calendar"></i>&nbsp;
                            <span></span>
                            <i class="fa fa-caret-down"></i>
                        </div>
                    </div>
                    <input type="hidden" id="compareDate" name="compareDate" value="">
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            Filter
                        </button>
                    </div>
                </form>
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
                    @php $tp = 0 ; $tr = 0 @endphp
                        @foreach($dailyTotals as $total)
                            @php $difference = ($total->total_payments ?? 0) - ($total->total_received ?? 0);
                                $tp += $total->total_payments ; $tr += $total->total_received ;
                            @endphp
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
                            <tr>
                                <td><b>Total</b></td>
                                <td></td>
                                <td><b>{{ $tp }}</b></td>
                                <td><b>{{ $tr }}</b></td>
                                <td class="text-white @if($tp - $tr > 0) bg-danger @elseif($tp - $tr < 0) bg-success @else bg-secondary @endif">
                                    <b>{{ $tp - $tr }}</b></td>
                            </tr>
                    </tbody>
                </table>
                {{ $dailyTotals->links() }}
            </div>
        </div>
    </div>
@endsection
@vite(['resources/js/dashboard/compare.js'])

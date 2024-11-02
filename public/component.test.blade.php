@extends('layouts.web-master')
@section('title','Compare')
@section('content')
    <x-date-range-picker id="receivedAmountsDate" action="{{ route('receivedAmounts.search') }}" />

@endsection

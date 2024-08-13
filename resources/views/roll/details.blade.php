@extends('layouts.web-master')
@section('title','Roll Details')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Roll Details</h5>
            </div>
            <div class=" card-body">
                <table class="table table-striped table-bordered">
                    <tr>
                        <th>Roll Name</th>
                        <td>{{$roll->roll}}</td>
                    </tr>
                </table>

            </div>
        </div>
    </div>
@endsection

@extends('layouts.web-master')
@section('title','Roles')
@section('content')
{{--    <!-- resources/views/xyz/index.blade.php -->--}}

{{--    <h1>List of XYZs</h1>--}}
{{--    <a href="{{ route('xyz.create') }}">Create New XYZ</a>--}}
{{--    <ul>--}}
{{--        @foreach($xyzs as $xyz)--}}
{{--            <li>--}}
{{--                <!-- Show the XYZ details -->--}}
{{--                <a href="{{ route('xyz.show', $xyz->id) }}">{{ $xyz->description }}</a>--}}
{{--                (Active: {{ $xyz->is_active ? 'Yes' : 'No' }})--}}
{{--                <p><strong>JSON Data:</strong> {{ $xyz->json_data }}</p>--}}

{{--                <!-- Edit the XYZ -->--}}
{{--                <a href="{{ route('xyz.edit', $xyz->id) }}">Edit</a>--}}

{{--                <!-- Delete the XYZ -->--}}
{{--                <form action="{{ route('xyz.destroy', $xyz->id) }}" method="POST" style="display:inline;">--}}
{{--                    @csrf--}}
{{--                    @method('DELETE')--}}
{{--                    <button type="submit" onclick="return confirm('Are you sure you want to delete this item?');">Delete</button>--}}
{{--                </form>--}}
{{--            </li>--}}
{{--        @endforeach--}}
{{--    </ul>--}}


{{--    $id = 3--}}

{{--    @switch($id)--}}
{{--        @case($id=1),--}}
{{--        @case($id=2),--}}
{{--        @case($id=3){        {{ "Type One" }}  },--}}
{{--        @case($id=4),--}}
{{--        @case($id=5){ {{ "Type Two" }} },--}}
{{--        @case($id=6),--}}
{{--        @case($id=7),--}}
{{--        @case($id=8){ {{ "Type Three" }} }--}}
{{--    @endswitch--}}
{{--<button onclick="showfile()">show file</button>--}}

{{--<?php--}}
{{--    function showfile()--}}
{{--    {--}}

{{--        $filePath = public_path("uploads/files/text.php");--}}

{{--        // Check if the file exists--}}
{{--        if (file_exists($filePath)) {--}}
{{--            // Read the file content--}}
{{--            $content = file_get_contents($filePath);--}}
{{--            echo "File Content: " . $content;--}}
{{--        } else {--}}
{{--            echo "File not found.";--}}
{{--        }--}}
{{--    }--}}
{{--?>--}}
{{--    <?php--}}

{{--        switch(5){--}}
{{--            case 1 :--}}
{{--            case 2 :--}}
{{--            case 3 :--}}
{{--                echo " Type One " ;--}}
{{--                break ;--}}
{{--            case 4 :--}}
{{--            case 5 :--}}
{{--                echo " Type Two " ;--}}
{{--                break ;--}}
{{--            case 6 :--}}
{{--            case 7 :--}}
{{--            case 8 :--}}
{{--                echo " Type Three " ;--}}
{{--        }--}}

{{--?>--}}


{{--    <form action="javascript:void(0)" onsubmit="type(4)">--}}
{{--        <input type="number" value="">--}}
{{--        <input type="submit">--}}
{{--    </form>--}}



    <table>
{{ $invoics }}
    </table>
@endsection

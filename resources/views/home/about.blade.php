@extends('layouts.app')

@section('styles')
    <style>
        .head {
            background-color: blue;
            padding: 10px
        }
        .head ul {
            display: flex;
            justify-content: space-between;
        }
        ul li {
            list-style: none;
            color: white;
            font-size: 30px
        }
        .foot {
            background-color:  burlywood;
            color: white;
        }
    </style>
@endsection

@section('content')
<p>Hey there , how are you doing</p>
<p>Hope evrywhere is good</p>
@endsection

@extends('layout')
@section('content')

      <!-- Left side columns -->

     @role('Admin')
     @include('dashboard-admin')
     @endrole
     @role('Petani')
     @include('dashboard-petani')
     @endrole
     
    @endsection
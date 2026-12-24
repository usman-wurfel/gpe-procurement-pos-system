@php
    $layout = config('database.connections.GPEsaas_landlord') ? 'landlord.layout.main' : 'backend.layout.main';
@endphp

@extends($layout)

@section('title','Admin | Version')
@section('content')

    @if (session()->has('message'))
    <div class="alert alert-success alert-dismissible text-center"><button type="button" class="close"
            data-dismiss="alert" aria-label="Close"><span
                aria-hidden="true">&times;</span></button>{!! session()->get('message') !!}</div>
    @endif
    @if (session()->has('not_permitted'))
    <div class="alert alert-danger alert-dismissible text-center"><button type="button" class="close"
            data-dismiss="alert" aria-label="Close"><span
                aria-hidden="true">&times;</span></button>{{ session()->get('not_permitted') }}</div>
    @endif

    <section id="oldVersionSection" class="container mt-5 text-center">
        <div class="card">
            <div class="card-body">
                <h4 class="text-center text-info">Your current version is <span>{{ env('VERSION') }}</span></h4>
                <p>Please upgrade the application manually from your deployment package.</p>
            </div>
        </div>
    </section>
@endsection

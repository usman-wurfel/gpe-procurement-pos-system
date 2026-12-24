@php
    $db_str = '';
    $isLandlord = 0;
    if (!config('database.connections.GPEsaas_landlord')) {
        $layout = 'backend.layout.main';
        $db_str = 'db.';
    }
    else {
        $isLandlord = 1;
        $layout = 'landlord.layout.main';
    }
@endphp

@extends($layout)
@section('content')

@push('css')
<style>
.table td {
    background: #FFF;
}
</style>
@endpush

<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section>
    <div class="container-fluid">
        <div class="card-header mt-2">
            <h3 class="text-center">{{__($db_str.'Addon List')}}</h3>
        </div>
    </div>
    <div class="table-responsive container-fluid mt-5">
        <table id="department-table" class="table">
            <thead>
                <tr>
                    <th>{{__($db_str.'name')}}</th>
                    <th style="width:65%">{{__($db_str.'Description')}}</th>
                    <th style="width:200px" class="not-exported">{{__($db_str.'action')}}</th>
                </tr>
            </thead>
            <tbody>
                @if (!config('database.connections.GPEsaas_landlord'))
                <tr>
                    <td>GPESaaS</td>
                    <td>It's a standalone application to start subscription business with GPE. It is a multi tenant system and each client will have their separate database. This application comes with free landing page, unlimited custom pages, blog, payment gateway and lots more.</td>
                    <td>
                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#installSaasModal">
                            <i class="dripicons-download"></i> Install
                        </button>
                    </td>
                </tr>
                @endif
                <tr>
                    <td>GPE{{$isLandlord ? 'SaaS' : ''}} eCommerce</td>
                    <td>Start an eCommerce store and manage all aspects of your eCommerce site from within GPE{{$isLandlord ? 'SaaS' : ''}}. From inventories, customers, deliveries to CMS website, SEO and everything in between!</td>
                    <td>
                        @php
                        $ecommerceInstalled = $isLandlord
                            ? file_exists(base_path('Modules/Ecommerce'))
                            : in_array('ecommerce', explode(',', $general_setting->modules));
                        @endphp
                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#installeCommerceModal">
                            <i class="dripicons-download"></i> {{ $ecommerceInstalled ? 'Update' : 'Install' }}
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>GPE{{$isLandlord ? 'SaaS' : ''}} Mobile App</td>
                    <td>GPE{{$isLandlord ? 'SaaS' : ''}} Mobile App - All-in-one mobile POS, inventory, HRM & accounting management app.</td>
                    <td>
                        @php
                        $apiInstalled = $isLandlord
                            ? file_exists(base_path('app/Http/Controllers/Api'))
                            : in_array('api', explode(',', $general_setting->modules));
                        @endphp
                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#installApiModal">
                            <i class="dripicons-download"></i> {{ $apiInstalled ? 'Update' : 'Install' }}
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>GPE{{$isLandlord ? 'SaaS' : ''}} WooCommerce</td>
                    <td>An addon to integrate GPE{{$isLandlord ? 'SaaS' : ''}} with your existing WooCommerce website.</td>
                    <td>
                        @php
                        $woocommerceInstalled = $isLandlord
                            ? file_exists(base_path('Modules/Woocommerce'))
                            : in_array('woocommerce', explode(',', $general_setting->modules));
                        @endphp
                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#installWooCommerceModal">
                            <i class="dripicons-download"></i> {{ $woocommerceInstalled ? 'Update' : 'Install' }}
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<div id="installSaasModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            {!! Form::open(['route' => 'saas.install', 'method' => 'post']) !!}
            <div class="modal-header">
                <h5 class="modal-title">Install GPESaaS</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <p>Install this add-on from the local package files.</p>
                <input type="submit" value="{{__($db_str.'submit')}}" class="btn btn-primary">
            </div>
            {{ Form::close() }}
        </div>
    </div>
</div>

<div id="installeCommerceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            {!! Form::open(['route' => ($isLandlord) ? 'saas.ecommerce.install' : 'ecommerce.install', 'method' => 'post']) !!}
            <div class="modal-header">
                <h5 class="modal-title">Install eCommerce Add-on</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <p>Install this add-on from the local package files.</p>
                <input type="submit" value="{{__($db_str.'submit')}}" class="btn btn-primary">
            </div>
            {{ Form::close() }}
        </div>
    </div>
</div>

<div id="installApiModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            {!! Form::open(['route' => ($isLandlord) ? 'saas.api.install' : 'api.install', 'method' => 'post']) !!}
            <div class="modal-header">
                <h5 class="modal-title">Install API Add-on</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <p>Install this add-on from the local package files.</p>
                <input type="submit" value="{{__($db_str.'submit')}}" class="btn btn-primary">
            </div>
            {{ Form::close() }}
        </div>
    </div>
</div>

<div id="installWooCommerceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            {!! Form::open(['route' => ($isLandlord) ? 'saas.woocommerce.install' : 'woocommerce.install', 'method' => 'post']) !!}
            <div class="modal-header">
                <h5 class="modal-title">Install WooCommerce Add-on</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
            </div>
            <div class="modal-body">
                <p>Install this add-on from the local package files.</p>
                <input type="submit" value="{{__($db_str.'submit')}}" class="btn btn-primary">
            </div>
            {{ Form::close() }}
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>
@endpush

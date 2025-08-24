@extends('layouts.home')
@section('title_page', 'Dashboard Santri')
@section('content')

    <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary-2">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Nama Santri</h4>
                    </div>
                    <div class="card-body">
                        {{ $santri->name ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary-2">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Email</h4>
                    </div>
                    <div class="card-body">
                        {{ $santri->email ?? ($santri->user->email ?? '-') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary-2">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Kelas</h4>
                    </div>
                    <div class="card-body">
                        {{ $santri->kelas ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-2">
                <div class="card-icon bg-primary-2">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Total Syahriah Dibayar</h4>
                    </div>
                    <div class="card-body">
                        <h5>Rp. {{ number_format($totalBayar, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-2">
                <div class="card-icon bg-primary-2">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Saldo Syahriah</h4>
                    </div>
                    <div class="card-body">
                        <h5>Rp. {{ number_format($saldo, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

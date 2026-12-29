@extends('layouts.main')

@section('content')

<h1>Welcome to VRBench</h1>
<p>Record, manage and compare your VR performance benchmarks.</p>

<div class="row mt-4">

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Headsets</h5>
                <p class="card-text">Manage your VR headsets.</p>
                <a href="/headsets" class="btn btn-primary">View Headsets</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Configurations</h5>
                <p class="card-text">Manage your VR setup and settings.</p>
                <a href="/configurations" class="btn btn-primary">View Configurations</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Benchmarks</h5>
                <p class="card-text">Record and compare performance results.</p>
                <a href="/benchmarks" class="btn btn-primary">View Benchmarks</a>
            </div>
        </div>
    </div>

</div>

@endsection
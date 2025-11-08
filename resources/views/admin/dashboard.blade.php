@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>Dashboard</h2>
  <div class="text-muted">Welcome, {{ auth()->user()->name }}</div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
  <div class="col-md-3">
    <div class="card text-white bg-primary">
      <div class="card-body">
        <h6 class="card-title">Total Orders</h6>
        <h2 class="mb-0">{{ $stats['total_orders'] }}</h2>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white bg-warning">
      <div class="card-body">
        <h6 class="card-title">Pending Orders</h6>
        <h2 class="mb-0">{{ $stats['pending_orders'] }}</h2>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white bg-success">
      <div class="card-body">
        <h6 class="card-title">Completed Orders</h6>
        <h2 class="mb-0">{{ $stats['completed_orders'] }}</h2>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white bg-info">
      <div class="card-body">
        <h6 class="card-title">Total Products</h6>
        <h2 class="mb-0">{{ $stats['total_products'] }}</h2>
      </div>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Quick Actions</h5>
      </div>
      <div class="card-body">
        <div class="d-flex gap-2">
          <a href="{{ route('admin.orders.index') }}" class="btn btn-primary">View All Orders</a>
          <a href="{{ route('home') }}" class="btn btn-outline-secondary" target="_blank">View Website</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

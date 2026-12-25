@extends('layouts.store')

@section('title', __('messages.dropship_order_list'))
@section('content')

<section class="sub-bnr" data-stellar-background-ratio="0.5">
  <div class="position-center-center">
    <div class="container">
      <h4>{{ __('messages.dropship_order_list') }}</h4>
      <ol class="breadcrumb">
        <li><a href="{{ route('home') }}">{{ __('messages.articles_home') }}</a></li>
        <li><a href="{{ route('dropship.dashboard') }}">{{ __('messages.dashboard') }}</a></li>
        <li class="active">{{ __('messages.orders') }}</li>
      </ol>
    </div>
  </div>
</section>

<div id="content">
  <section class="padding-top-100 padding-bottom-100">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="mb-0">{{ __('messages.dropship_order_list') }}</h5>
              <a href="{{ route('dropship.checkout.index') }}" class="btn btn-sm btn-primary">
                <i class="fa fa-plus"></i> {{ __('messages.dropship_new_order') }}
              </a>
            </div>
            <div class="card-body">

              <!-- Filters -->
              <form method="GET" class="mb-4">
                <div class="row">
                  <div class="col-md-3">
                    <select name="status" class="form-control" onchange="this.form.submit()">
                      <option value="">Semua Status</option>
                      <option value="pending_payment" {{ request('status') == 'pending_payment' ? 'selected' : '' }}>{{ __('messages.dropship_waiting_payment') }}</option>
                      <option value="payment_submitted" {{ request('status') == 'payment_submitted' ? 'selected' : '' }}>{{ __('messages.dropship_proof_uploaded') }}</option>
                      <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>{{ __('messages.dropship_confirmed') }}</option>
                      <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>{{ __('messages.dropship_processed') }}</option>
                      <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>{{ __('messages.dropship_sent') }}</option>
                      <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>{{ __('messages.dropship_completed') }}</option>
                      <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{ __('messages.dropship_cancelled') }}</option>
                    </select>
                  </div>
                </div>
              </form>

              @if($orders->isEmpty())
                <p class="text-muted text-center">{{ __('messages.dropship_no_orders') }}</p>
              @else
                <div class="table-responsive">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th>{{ __('messages.dropship_order_number') }}</th>
                        <th>{{ __('messages.dropship_order_date') }}</th>
                        <th>{{ __('messages.dropship_items') }}</th>
                        <th>{{ __('messages.dropship_total') }}</th>
                        <th>{{ __('messages.dropship_payment_status') }}</th>
                        <th>{{ __('messages.dropship_order_status') }}</th>
                        <th>{{ __('messages.dropship_action') }}</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($orders as $order)
                      <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $order->items_count }} item</td>
                        <td><strong>{{ formatRupiah($order->total) }}</strong></td>
                        <td>
                          <span class="badge bg-{{ $order->payment_status == 'confirmed' ? 'success' : ($order->payment_status == 'paid' ? 'info' : 'warning') }}">
                            {{ $order->payment_status_label }}
                          </span>
                        </td>
                        <td>
                          <span class="badge bg-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'secondary') }}">
                            {{ $order->status_label }}
                          </span>
                        </td>
                        <td>
                          <a href="{{ route('dropship.orders.show', $order->order_number) }}" class="btn btn-sm btn-outline-primary">
                            {{ __('messages.dropship_detail') }}
                          </a>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>

                <div class="d-flex justify-content-center">
                  {{ $orders->links() }}
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

@endsection

@extends('layouts.app')

@section('title', 'UPI Payment & Order Confirm — Smart Canteen')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 820px;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="z-heading fs-4 fw-bold mb-1">UPI Payment &amp; Order Confirmation</h2>
            <p class="z-text-secondary small mb-0">अपनी UPI ID डालें और Proceed करके ऑर्डर कन्फर्म करें।</p>
        </div>
        <a href="{{ route('student.home') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            &larr; Menu पर वापस जाएं
        </a>
    </div>

    @if (session('confirmed_order'))
        @php $conf = session('confirmed_order'); @endphp
        <div class="card border-0 shadow-sm rounded-4 mb-4 border-start border-success border-4">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <span class="badge bg-success fs-6 px-3 py-2 rounded-pill">
                        Order Confirmed
                    </span>
                    <span class="fw-bold fs-5 text-dark">Token: {{ $conf['token_number'] }}</span>
                </div>
                <p class="mb-1"><strong>Dish:</strong> {{ $conf['dish_name'] }} &times; {{ $conf['qty'] }}</p>
                <p class="mb-1"><strong>Paid Amount:</strong> ₹{{ $conf['total_amount'] }} (UPI: {{ $conf['upi_id'] }})</p>
                <p class="mb-0 text-muted small">
                    Current Order Status: <strong>{{ strtoupper($conf['status']) }}</strong> (लाइव प्रोग्रेस ट्रैकिंग हम अगले स्टेप में जोड़ेंगे)
                </p>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <span class="badge bg-light text-dark border mb-2">{{ $foodItem->category->name ?? 'Canteen Item' }}</span>
                    <h5 class="fw-bold mb-1">{{ $foodItem->name }}</h5>
                    <p class="text-muted small mb-3">{{ $foodItem->description ?: 'Freshly prepared at campus canteen.' }}</p>
                    <hr>
                    <div class="d-flex justify-content-between small mb-2">
                        <span>Unit Price</span>
                        <strong>₹{{ number_format((float) $foodItem->price, 0) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span>Quantity</span>
                        <strong>{{ $qty }}</strong>
                    </div>
                    <div class="d-flex justify-content-between fs-6 fw-bold pt-2 border-top">
                        <span>Total Payable</span>
                        <span class="text-danger">₹{{ number_format($totalAmount, 0) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">UPI Payment (Demo / Simulated)</h5>

                    <form action="{{ route('student.checkout.confirm') }}" method="POST">
                        @csrf
                        <input type="hidden" name="food_item_id" value="{{ $foodItem->id }}">
                        <input type="hidden" name="qty" value="{{ $qty }}">

                        <div class="mb-3">
                            <label for="upi_id" class="form-label fw-semibold">आपकी UPI ID डालें</label>
                            <input
                                type="text"
                                name="upi_id"
                                id="upi_id"
                                value="{{ old('upi_id') }}"
                                class="form-control form-control-lg @error('upi_id') is-invalid @enderror"
                                placeholder="उदाहरण: rahul@oksbi या demo@upi"
                                required
                            >
                            @error('upi_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">कोई भी डमी UPI ID डालकर Proceed कर सकते हैं।</div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" name="action" value="proceed" class="btn btn-primary px-4 py-2 fw-bold">
                                Proceed &amp; Confirm Order (₹{{ number_format($totalAmount, 0) }})
                            </button>
                            <a href="{{ route('student.home') }}" class="btn btn-light border px-3 py-2">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
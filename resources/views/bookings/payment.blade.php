@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="fas fa-credit-card me-2"></i>
                Complete Payment
            </h1>
        </div>
    </div>

    <div class="row">
        <!-- Payment Form -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Payment Details</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('bookings.process-payment', $booking) }}" method="POST" id="paymentForm">
                        @csrf

                        <!-- Payment Method Selection -->
                        <div class="mb-4">
                            <label class="form-label">Select Payment Method *</label>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="card payment-method" data-method="card">
                                        <div class="card-body text-center">
                                            <input type="radio" name="payment_method" value="card" id="card" class="form-check-input me-2" required>
                                            <label for="card" class="form-check-label">
                                                <i class="fas fa-credit-card fa-2x text-primary mb-2 d-block"></i>
                                                <strong>Credit/Debit Card</strong>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <div class="card payment-method" data-method="upi">
                                        <div class="card-body text-center">
                                            <input type="radio" name="payment_method" value="upi" id="upi" class="form-check-input me-2" required>
                                            <label for="upi" class="form-check-label">
                                                <i class="fas fa-mobile-alt fa-2x text-success mb-2 d-block"></i>
                                                <strong>UPI Payment</strong>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <div class="card payment-method" data-method="bank_transfer">
                                        <div class="card-body text-center">
                                            <input type="radio" name="payment_method" value="bank_transfer" id="bank_transfer" class="form-check-input me-2" required>
                                            <label for="bank_transfer" class="form-check-label">
                                                <i class="fas fa-university fa-2x text-info mb-2 d-block"></i>
                                                <strong>Bank Transfer</strong>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <div class="card payment-method" data-method="cash">
                                        <div class="card-body text-center">
                                            <input type="radio" name="payment_method" value="cash" id="cash" class="form-check-input me-2" required>
                                            <label for="cash" class="form-check-label">
                                                <i class="fas fa-money-bill-wave fa-2x text-warning mb-2 d-block"></i>
                                                <strong>Pay at Venue</strong>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Form Fields (shown based on selection) -->
                        <div id="card-details" class="payment-details" style="display: none;">
                            <h6 class="mb-3">Card Details</h6>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="card_number" class="form-label">Card Number</label>
                                    <input type="text" class="form-control" id="card_number" placeholder="1234 5678 9012 3456" maxlength="19">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="expiry" class="form-label">Expiry Date</label>
                                    <input type="text" class="form-control" id="expiry" placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cvv" class="form-label">CVV</label>
                                    <input type="text" class="form-control" id="cvv" placeholder="123" maxlength="4">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="card_name" class="form-label">Cardholder Name</label>
                                    <input type="text" class="form-control" id="card_name" placeholder="John Doe">
                                </div>
                            </div>
                        </div>

                        <div id="upi-details" class="payment-details" style="display: none;">
                            <h6 class="mb-3">UPI Payment</h6>
                            <div class="mb-3">
                                <label for="upi_id" class="form-label">UPI ID</label>
                                <input type="text" class="form-control" id="upi_id" placeholder="yourname@upi">
                            </div>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                You will be redirected to your UPI app to complete the payment.
                            </div>
                        </div>

                        <div id="bank-details" class="payment-details" style="display: none;">
                            <h6 class="mb-3">Bank Transfer Details</h6>
                            <div class="alert alert-info">
                                <strong>Bank Details:</strong><br>
                                Account Name: Sports Venue Booking<br>
                                Account Number: 1234567890<br>
                                IFSC Code: SBIN0001234<br>
                                Bank: State Bank of India
                            </div>
                            <div class="mb-3">
                                <label for="transaction_ref" class="form-label">Transaction Reference</label>
                                <input type="text" class="form-control" id="transaction_ref" placeholder="Enter transaction reference number">
                            </div>
                        </div>

                        <div id="cash-details" class="payment-details" style="display: none;">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Pay at Venue:</strong> You can pay the amount directly at the venue before your booking time. 
                                Please carry the exact amount or card for payment.
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-success btn-lg" id="payButton">
                                <i class="fas fa-lock me-2"></i>
                                Complete Payment - ₹{{ number_format($booking->total_amount, 2) }}
                            </button>
                            <a href="{{ route('bookings.show', $booking) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>
                                Back to Booking
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Booking Summary -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Booking Summary</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Booking ID:</strong><br>
                        <span class="text-muted">#{{ $booking->id }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Venue:</strong><br>
                        <span class="text-muted">{{ $booking->venue->name }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Ground:</strong><br>
                        <span class="text-muted">{{ $booking->ground->name }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Sport:</strong><br>
                        <span class="text-muted">
                            <i class="fas {{ $booking->sport->icon ?? 'fa-running' }} me-1"></i>
                            {{ $booking->sport->name }}
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Date & Time:</strong><br>
                        <span class="text-muted">
                            {{ $booking->booking_date->format('M d, Y') }}<br>
                            {{ $booking->start_time }} - {{ $booking->end_time }}
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Duration:</strong><br>
                        <span class="text-muted">{{ $booking->getDurationHours() }} hour(s)</span>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <strong>Total Amount:</strong><br>
                        <span class="h4 text-success">₹{{ number_format($booking->total_amount, 2) }}</span>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-shield-alt me-2"></i>
                        <small>Your payment is secured with 256-bit SSL encryption.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.payment-method {
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.payment-method:hover {
    border-color: #007bff;
    transform: translateY(-2px);
}

.payment-method.selected {
    border-color: #007bff;
    background-color: #f8f9ff;
}

.payment-details {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 1rem;
    background-color: #f8f9fa;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('.payment-method');
    const paymentDetails = document.querySelectorAll('.payment-details');
    const payButton = document.getElementById('payButton');

    // Handle payment method selection
    paymentMethods.forEach(method => {
        method.addEventListener('click', function() {
            const radio = this.querySelector('input[type="radio"]');
            const methodType = this.dataset.method;
            
            // Update radio selection
            radio.checked = true;
            
            // Update visual selection
            paymentMethods.forEach(m => m.classList.remove('selected'));
            this.classList.add('selected');
            
            // Show/hide payment details
            paymentDetails.forEach(detail => detail.style.display = 'none');
            const targetDetail = document.getElementById(methodType + '-details');
            if (targetDetail) {
                targetDetail.style.display = 'block';
            }
            
            // Update button text
            updatePayButton(methodType);
        });
    });

    function updatePayButton(method) {
        const amount = '₹{{ number_format($booking->total_amount, 2) }}';
        let buttonText = '';
        
        switch(method) {
            case 'card':
                buttonText = `<i class="fas fa-credit-card me-2"></i>Pay with Card - ${amount}`;
                break;
            case 'upi':
                buttonText = `<i class="fas fa-mobile-alt me-2"></i>Pay with UPI - ${amount}`;
                break;
            case 'bank_transfer':
                buttonText = `<i class="fas fa-university me-2"></i>Confirm Bank Transfer - ${amount}`;
                break;
            case 'cash':
                buttonText = `<i class="fas fa-money-bill-wave me-2"></i>Confirm Booking - Pay at Venue`;
                break;
            default:
                buttonText = `<i class="fas fa-lock me-2"></i>Complete Payment - ${amount}`;
        }
        
        payButton.innerHTML = buttonText;
    }

    // Card number formatting
    const cardNumberInput = document.getElementById('card_number');
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });
    }

    // Expiry date formatting
    const expiryInput = document.getElementById('expiry');
    if (expiryInput) {
        expiryInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });
    }
});
</script>
@endpush
@endsection

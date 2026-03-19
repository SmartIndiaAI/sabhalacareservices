@extends('components.layouts.app')

@section('title', 'Processing Payment')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 text-center">
    <div class="inline-block p-8 bg-white rounded-3xl shadow-2xl border border-gray-100 animate-pulse">
        <div class="mb-6">
            <svg class="w-16 h-16 text-primary mx-auto animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Processing Your Order</h1>
        <p class="text-gray-600 mb-8">Please wait while we set up your secure payment gateway...</p>
        
        <form action="{{ route('checkout.callback') }}" method="POST" id="razorpayForm">
            @csrf
            <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
            <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
            <input type="hidden" name="razorpay_signature" id="razorpay_signature">
        </form>

        <button id="rzp-button1" class="hidden">Pay Now</button>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var options = {
        "key": "{{ $apiKey }}",
        "amount": {{ (int)$amount }}, // Integer
        "currency": "INR",
        "name": "UrbanMali Reference",
        "description": "Plant Package Purchase",
        "order_id": "{{ $razorpayOrderId }}",
        "handler": function (response){
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
            document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
            document.getElementById('razorpay_signature').value = response.razorpay_signature;
            document.getElementById('razorpayForm').submit();
        },
        "prefill": {
            "name": "{{ $userInfo['first_name'] }} {{ $userInfo['last_name'] ?? '' }}",
            "email": "{{ $userInfo['email'] }}",
            "contact": "{{ $userInfo['phone'] }}"
        },
        "theme": {
            "color": "#2D5A27"
        },
        "modal": {
            "ondismiss": function(){
                window.location.href = "{{ route('shop.index') }}";
            }
        }
    };
    
    try {
        var rzp1 = new Razorpay(options);
        
        rzp1.on('payment.failed', function (response){
            fetch('{{ route('checkout.fail', $order->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(response)
            }).finally(() => {
                alert("Payment Failed: " + response.error.description);
                window.location.reload();
            });
        });

        // Auto open with a slight delay to ensure script is ready
        setTimeout(function(){
            rzp1.open();
            // Show the button as a fallback if it doesn't open
            document.getElementById('rzp-button1').classList.remove('hidden');
            document.getElementById('rzp-button1').classList.add('inline-block', 'bg-primary', 'text-white', 'px-6', 'py-3', 'rounded-xl', 'font-bold');
        }, 1000);
    } catch (e) {
        console.error("Razorpay error:", e);
        alert("Could not load payment gateway. Please check your internet connection.");
    }

    document.getElementById('rzp-button1').onclick = function(e){
        rzp1.open();
        e.preventDefault();
    }
</script>
@endsection

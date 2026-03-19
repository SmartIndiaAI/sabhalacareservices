@extends('components.layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
        
        <!-- Checkout Content -->
        <div>
            <div class="text-sm font-medium text-gray-500 mb-8 flex items-center space-x-2">
                <a href="{{ route('cart.index') }}" class="hover:text-primary transition-colors">Cart</a>
                <span>›</span>
                <span class="text-gray-900">Information & Shipping</span>
                <span>›</span>
                <span>Payment</span>
            </div>

            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <div class="mb-10">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Contact information</h2>
                    <div>
                        <input type="email" name="email" placeholder="Email" required class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary mb-3">
                        <label class="flex items-center text-sm text-gray-600">
                            <input type="checkbox" name="offers" class="mr-2 rounded text-primary focus:ring-primary">
                            Email me with news and offers
                        </label>
                    </div>
                </div>

                <div class="mb-10">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Shipping address</h2>
                    <div class="space-y-4">
                        <select name="country" class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary bg-white">
                            <option>India</option>
                        </select>
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" name="first_name" placeholder="First name" required class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                            <input type="text" name="last_name" placeholder="Last name" class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>
                        <div class="rounded-xl border border-gray-200 bg-white p-4">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-gray-900">Current location</p>
                                    <p class="text-sm text-gray-600">Use GPS, adjust the pin, then confirm your delivery location.</p>
                                </div>
                                <button type="button" id="useCurrentLocationBtn" class="inline-flex items-center justify-center bg-secondary hover:bg-yellow-600 text-white font-bold py-3 px-5 rounded-xl shadow-sm transition-colors">
                                    Use current location
                                </button>
                            </div>
                            <div class="mt-3">
                                <input type="hidden" name="delivery_lat" id="delivery_lat">
                                <input type="hidden" name="delivery_lng" id="delivery_lng">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                    <div class="text-sm text-gray-600">
                                        <span class="font-medium text-gray-900">GPS:</span>
                                        <span id="gpsStatus">Not set</span>
                                    </div>
                                    <a id="gpsMapsLink" href="#" target="_blank" rel="noopener" class="text-sm font-semibold text-primary hover:text-primary-dark hidden">
                                        Open in Google Maps
                                    </a>
                                </div>
                                <p id="gpsError" class="text-sm text-red-600 mt-2 hidden"></p>
                            </div>
                        </div>
                        <input type="text" name="address" placeholder="Flat, floor, building name" required class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                        <input type="text" name="street" placeholder="Address" class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                        <div class="grid grid-cols-3 gap-4">
                            <input type="text" name="city" placeholder="City" required class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                            <select name="state" class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary bg-white">
                                <option>Karnataka</option>
                                <option>Maharashtra</option>
                                <option>Delhi</option>
                            </select>
                            <input type="text" name="pincode" placeholder="PIN code" required class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>
                        <input type="tel" name="phone" placeholder="Phone" required class="w-full border border-gray-300 rounded p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>
                </div>

                <div class="mb-10">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Payment method</h2>
                    <div class="space-y-3">
                        <label class="flex items-center justify-between border border-gray-200 rounded-xl p-4 cursor-pointer hover:border-primary transition-colors">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="razorpay" checked class="text-primary focus:ring-primary">
                                <div>
                                    <p class="font-semibold text-gray-900">Razorpay</p>
                                    <p class="text-sm text-gray-600">Pay online securely</p>
                                </div>
                            </div>
                        </label>
                        <label class="flex items-center justify-between border border-gray-200 rounded-xl p-4 cursor-pointer hover:border-primary transition-colors">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="cod" class="text-primary focus:ring-primary">
                                <div>
                                    <p class="font-semibold text-gray-900">Cash on delivery</p>
                                    <p class="text-sm text-gray-600">Pay when you receive the order</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Pay Button (Mock implementation for now) -->
                <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                    <a href="{{ route('cart.index') }}" class="text-primary hover:text-primary-dark font-medium">&lt; Return to cart</a>
                    <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-bold py-4 px-10 rounded-xl shadow-lg transition-colors">
                        Continue to payment
                    </button>
                </div>
            </form>
        </div>

        <!-- Order Summary Sidebar -->
        <div class="bg-gray-50 -mx-4 sm:-mx-6 lg:mx-0 px-4 sm:px-6 lg:px-8 py-10 lg:py-0 lg:bg-transparent border-t lg:border-t-0 lg:border-l border-gray-200 h-full">
            <div class="sticky top-24 lg:pl-8">
                <ul class="divide-y divide-gray-200 mb-6">
                    @php $total = 0 @endphp
                    @foreach($cart as $id => $details)
                    @php $total += $details['price'] * $details['quantity'] @endphp
                    <li class="py-4 flex items-center">
                        <div class="relative">
                            @if($details['image'])
                                <img src="{{ \Illuminate\Support\Str::startsWith($details['image'], ['http://', 'https://']) ? $details['image'] : Storage::url($details['image']) }}" alt="{{ $details['name'] }}" class="w-16 h-16 object-cover rounded shadow-sm border border-gray-200">
                            @else
                                <div class="w-16 h-16 bg-gray-200 rounded border border-gray-200"></div>
                            @endif
                            <span class="absolute -top-2 -right-2 bg-gray-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">{{ $details['quantity'] }}</span>
                        </div>
                        <div class="ml-4 flex-1">
                            <h4 class="text-sm font-bold text-gray-900">{{ $details['name'] }}</h4>
                            <p class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', $details['package'])) }}</p>
                        </div>
                        <span class="text-sm font-medium text-gray-900">₹ {{ number_format($details['price'] * $details['quantity'], 2) }}</span>
                    </li>
                    @endforeach
                </ul>

                <div class="border-t border-gray-200 pt-4 mb-4">
                    <div class="flex justify-between text-sm mb-2 text-gray-600">
                        <span>Subtotal</span>
                        <span class="font-medium text-gray-900">₹ {{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Shipping</span>
                        <span class="font-medium text-gray-900">Calculated at next step</span>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4 flex justify-between items-center">
                    <span class="text-base font-medium text-gray-900">Total</span>
                    <div class="flex items-end">
                        <span class="text-xs text-gray-500 mr-2 mb-1">INR</span>
                        <span class="text-2xl font-bold text-gray-900">₹ {{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<!-- Location Preview Modal -->
<div id="locationModal" class="fixed inset-0 z-50 hidden" aria-hidden="true">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 h-full flex items-center">
        <div class="w-full bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100">
            <div class="p-5 sm:p-6 border-b border-gray-100 flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-lg font-extrabold text-gray-900">Confirm delivery location</h3>
                    <p class="text-sm text-gray-600 mt-1">Drag the pin to the exact spot, then confirm.</p>
                </div>
                <button type="button" id="closeLocationModal" class="text-gray-500 hover:text-gray-900 font-bold">
                    ✕
                </button>
            </div>

            <div class="p-5 sm:p-6">
                <div id="leafletMap" class="w-full rounded-xl border border-gray-200" style="height: 360px;"></div>
                <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="text-sm text-gray-700">
                        <span class="font-semibold text-gray-900">Selected:</span>
                        <span id="selectedCoords">-</span>
                    </div>
                    <div class="flex gap-3">
                        <button type="button" id="recenterPinBtn" class="bg-white border border-gray-300 hover:border-primary text-gray-900 font-bold py-3 px-5 rounded-xl transition-colors">
                            Re-center
                        </button>
                        <button type="button" id="confirmLocationBtn" class="bg-primary hover:bg-primary-dark text-white font-bold py-3 px-6 rounded-xl shadow-lg transition-colors">
                            Confirm location
                        </button>
                    </div>
                </div>
                <p id="locationModalError" class="text-sm text-red-600 mt-3 hidden"></p>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const btn = document.getElementById('useCurrentLocationBtn');
        const latEl = document.getElementById('delivery_lat');
        const lngEl = document.getElementById('delivery_lng');
        const gpsStatus = document.getElementById('gpsStatus');
        const gpsError = document.getElementById('gpsError');
        const mapsLink = document.getElementById('gpsMapsLink');

        function setError(message) {
            gpsError.textContent = message || '';
            gpsError.classList.toggle('hidden', !message);
        }

        function setConfirmedCoords(lat, lng) {
            latEl.value = lat;
            lngEl.value = lng;
            gpsStatus.textContent = `${Number(lat).toFixed(6)}, ${Number(lng).toFixed(6)}`;
            mapsLink.href = `https://www.google.com/maps?q=${encodeURIComponent(lat + ',' + lng)}`;
            mapsLink.classList.remove('hidden');
        }

        if (!btn) return;

        // Modal + Leaflet state
        const modal = document.getElementById('locationModal');
        const closeModalBtn = document.getElementById('closeLocationModal');
        const confirmBtn = document.getElementById('confirmLocationBtn');
        const recenterBtn = document.getElementById('recenterPinBtn');
        const selectedCoordsEl = document.getElementById('selectedCoords');
        const modalErrorEl = document.getElementById('locationModalError');
        let map = null;
        let marker = null;
        let pendingLatLng = null; // LatLng user is previewing
        let initialLatLng = null; // LatLng from GPS

        function setModalError(message) {
            modalErrorEl.textContent = message || '';
            modalErrorEl.classList.toggle('hidden', !message);
        }

        function openModal() {
            setModalError('');
            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
        }

        function updateSelectedCoords(latlng) {
            pendingLatLng = latlng;
            selectedCoordsEl.textContent = `${latlng.lat.toFixed(6)}, ${latlng.lng.toFixed(6)}`;
        }

        function ensureMap(lat, lng) {
            const center = { lat, lng };
            initialLatLng = center;

            openModal();

            if (!map) {
                map = L.map('leafletMap', { zoomControl: true }).setView([center.lat, center.lng], 16);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);
                marker = L.marker([center.lat, center.lng], { draggable: true }).addTo(map);

                marker.on('dragend', function () {
                    const ll = marker.getLatLng();
                    updateSelectedCoords(ll);
                });
            } else {
                map.setView([center.lat, center.lng], 16);
                marker.setLatLng([center.lat, center.lng]);
            }

            // Leaflet needs a layout tick after showing modal
            setTimeout(function () {
                map.invalidateSize();
            }, 50);

            updateSelectedCoords(marker.getLatLng());
        }

        closeModalBtn?.addEventListener('click', closeModal);
        modal?.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
        recenterBtn?.addEventListener('click', function () {
            if (!map || !marker || !initialLatLng) return;
            marker.setLatLng([initialLatLng.lat, initialLatLng.lng]);
            map.setView([initialLatLng.lat, initialLatLng.lng], 16);
            updateSelectedCoords(marker.getLatLng());
        });
        confirmBtn?.addEventListener('click', function () {
            setModalError('');
            if (!pendingLatLng) {
                setModalError('Please select a location on the map.');
                return;
            }
            setConfirmedCoords(pendingLatLng.lat, pendingLatLng.lng);
            closeModal();
        });

        btn.addEventListener('click', function () {
            setError('');
            if (!navigator.geolocation) {
                setError('Geolocation is not supported in this browser.');
                return;
            }

            btn.disabled = true;
            btn.textContent = 'Fetching...';

            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;
                    // Show preview modal first; only save on confirm.
                    ensureMap(lat, lng);
                    btn.disabled = false;
                    btn.textContent = 'Use current location';
                },
                function (err) {
                    setError(err && err.message ? err.message : 'Could not fetch your location. Please try again.');
                    btn.disabled = false;
                    btn.textContent = 'Use current location';
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
            );
        });

        const checkoutForm = document.querySelector(`form[action="{{ route('checkout.process') }}"]`);
        if (checkoutForm) {
            checkoutForm.addEventListener('submit', function (e) {
                if (!latEl.value || !lngEl.value) {
                    e.preventDefault();
                    setError('You must confirm your delivery location on the map before proceeding to payment.');
                    
                    // Give visual warning feedback on the button
                    btn.classList.add('ring-4', 'ring-red-300', 'bg-red-600');
                    btn.classList.remove('bg-secondary', 'hover:bg-yellow-600');
                    
                    setTimeout(() => {
                        btn.classList.remove('ring-4', 'ring-red-300', 'bg-red-600');
                        btn.classList.add('bg-secondary', 'hover:bg-yellow-600');
                    }, 2500);

                    // Scroll user back up to the button
                    btn.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        }
    })();
</script>
@endsection

<x-app-layout>
    <div class="bg-gray-50 py-12 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">{{ __('Checkout') }}</h1>

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Checkout Form -->
                <div class="w-full lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-sm p-8">
                        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                            @csrf
                            
                            <!-- Customer Info (Read Only for now since we rely on Auth) -->
                            <div class="mb-8">
                                <h2 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Customer Details</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                                        <input type="text" value="{{ auth()->user()->name }}" disabled class="w-full bg-gray-100 border-gray-300 rounded-md shadow-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                        <input type="email" value="{{ auth()->user()->email }}" disabled class="w-full bg-gray-100 border-gray-300 rounded-md shadow-sm">
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Method -->
                            <div class="mb-8">
                                <h2 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Payment Method</h2>
                                @error('payment_method')
                                    <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                                @enderror
                                
                                <div class="space-y-4">
                                    <label class="flex items-center p-4 border rounded-xl cursor-pointer hover:bg-gray-50 transition-colors border-indigo-200 bg-indigo-50" id="label-cod">
                                        <input type="radio" name="payment_method" value="cod" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" checked onchange="updatePaymentUI('cod')">
                                        <div class="ml-4 flex flex-col">
                                            <span class="block text-sm font-bold text-gray-900">Cash on Delivery</span>
                                            <span class="block text-sm text-gray-500">Pay when your order arrives.</span>
                                        </div>
                                    </label>

                                    <label class="flex items-center p-4 border rounded-xl cursor-pointer hover:bg-gray-50 transition-colors border-gray-200" id="label-card">
                                        <input type="radio" name="payment_method" value="card" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" onchange="updatePaymentUI('card')">
                                        <div class="ml-4 flex flex-col">
                                            <span class="block text-sm font-bold text-gray-900">Credit / Debit Card</span>
                                            <span class="block text-sm text-gray-500">Secure online payment. (Simulation)</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b">Order Summary</h2>
                        
                        <ul class="divide-y divide-gray-200 mb-6 max-h-64 overflow-y-auto">
                            @foreach($cart as $details)
                                <li class="py-3 flex justify-between">
                                    <div class="flex items-center">
                                        <span class="font-medium text-gray-900 text-sm mr-2">{{ $details['quantity'] }}x</span>
                                        <span class="text-sm text-gray-600 truncate max-w-[150px]">{{ $details['name'] }}</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">${{ number_format($details['price'] * $details['quantity'], 2) }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="space-y-3 mb-6 pt-4 border-t border-gray-200">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Shipping</span>
                                <span class="text-green-600 font-medium">Free</span>
                            </div>
                            <div class="flex justify-between text-xl font-bold text-gray-900 pt-3 border-t border-gray-200 mt-3">
                                <span>Total</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                        </div>

                        <button onclick="document.getElementById('checkout-form').submit()" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-4 rounded-xl transition-colors duration-300 shadow-md flex justify-center items-center gap-2 text-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Place Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updatePaymentUI(selected) {
            const codLabel = document.getElementById('label-cod');
            const cardLabel = document.getElementById('label-card');
            
            if (selected === 'cod') {
                codLabel.classList.add('border-indigo-200', 'bg-indigo-50');
                codLabel.classList.remove('border-gray-200');
                
                cardLabel.classList.remove('border-indigo-200', 'bg-indigo-50');
                cardLabel.classList.add('border-gray-200');
            } else {
                cardLabel.classList.add('border-indigo-200', 'bg-indigo-50');
                cardLabel.classList.remove('border-gray-200');
                
                codLabel.classList.remove('border-indigo-200', 'bg-indigo-50');
                codLabel.classList.add('border-gray-200');
            }
        }
    </script>
</x-app-layout>

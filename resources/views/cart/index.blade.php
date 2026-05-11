<x-app-layout>
    <div class="bg-gray-50 py-12 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">{{ __('messages.cart', [], app()->getLocale(), 'Shopping Cart') }}</h1>

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(count($cart) > 0)
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Cart Items -->
                    <div class="w-full lg:w-2/3">
                        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                            <ul class="divide-y divide-gray-200">
                                @foreach($cart as $id => $details)
                                    <li class="p-6 flex flex-col sm:flex-row items-center gap-6">
                                        <div class="w-24 h-24 flex-shrink-0 bg-gray-100 rounded-md overflow-hidden">
                                            <img src="{{ (isset($details['image']) && $details['image']) ? asset('storage/' . $details['image']) : 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=600&auto=format&fit=crop' }}" alt="{{ $details['name'] }}" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=600&auto=format&fit=crop';">
                                        </div>
                                        
                                        <div class="flex-1 flex flex-col justify-between w-full">
                                            <div class="flex justify-between">
                                                <div>
                                                    <h3 class="text-lg font-medium text-gray-900">{{ $details['name'] }}</h3>
                                                    <p class="mt-1 text-sm text-gray-500">${{ number_format($details['price'], 2) }} each</p>
                                                </div>
                                                <p class="text-lg font-bold text-gray-900">${{ number_format($details['price'] * $details['quantity'], 2) }}</p>
                                            </div>
                                            
                                            <div class="flex items-center justify-between mt-4">
                                                <div class="flex items-center border border-gray-300 rounded-lg">
                                                    <span class="px-4 py-1 text-gray-700 bg-gray-50">Qty: {{ $details['quantity'] }}</span>
                                                </div>
                                                
                                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-500 transition-colors">
                                                        Remove
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="w-full lg:w-1/3">
                        <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-6">
                            <h2 class="text-lg font-medium text-gray-900 mb-6">Order Summary</h2>
                            
                            <div class="space-y-4 mb-6">
                                <div class="flex justify-between text-gray-600">
                                    <span>Subtotal</span>
                                    <span>${{ number_format($total, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Shipping</span>
                                    <span>Free</span>
                                </div>
                                <div class="border-t border-gray-200 pt-4 flex justify-between text-lg font-bold text-gray-900">
                                    <span>Total</span>
                                    <span>${{ number_format($total, 2) }}</span>
                                </div>
                            </div>

                            <a href="{{ route('checkout.index') }}" class="w-full block text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl transition-colors duration-300 shadow-md hover:shadow-lg">
                                Proceed to Checkout
                            </a>
                            
                            <div class="mt-4 text-center">
                                <a href="{{ route('products.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500 font-medium">
                                    or Continue Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto text-gray-300 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Your cart is empty</h2>
                    <p class="text-gray-500 mb-8">Looks like you haven't added anything to your cart yet.</p>
                    <a href="{{ route('products.index') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl transition-colors duration-300 shadow-md">
                        Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

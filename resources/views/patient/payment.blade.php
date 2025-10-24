<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payment Processing') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Subscription Renewal Payment</h3>
                        <p class="text-sm text-gray-600">Complete your subscription renewal payment to continue receiving your supplements.</p>
                    </div>

                    <!-- Payment Summary -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h4 class="text-md font-medium text-gray-900 mb-4">Payment Summary</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">6-Month Subscription Fee:</span>
                                <span class="font-medium">${{ number_format($totalAmount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tax (8.5%):</span>
                                <span class="font-medium">${{ number_format($taxAmount, 2) }}</span>
                            </div>
                            <div class="flex justify-between border-t pt-2">
                                <span class="text-lg font-bold text-gray-900">Total Amount:</span>
                                <span class="text-lg font-bold text-gray-900">${{ number_format($finalTotal, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Form -->
                    <form id="paymentForm" class="space-y-6">
                        @csrf
                        
                        <!-- Payment Method Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Payment Method</label>
                            <div class="space-y-3">
                                <label class="flex items-center">
                                    <input type="radio" name="payment_method" value="credit_card" class="mr-3" checked>
                                    <span>Credit Card</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="payment_method" value="bank_transfer" class="mr-3">
                                    <span>Bank Transfer</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="payment_method" value="check" class="mr-3">
                                    <span>Check</span>
                                </label>
                            </div>
                        </div>

                        <!-- Credit Card Details (shown by default) -->
                        <div id="creditCardDetails" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="card_number" class="block text-sm font-medium text-gray-700">Card Number</label>
                                    <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="expiry_date" class="block text-sm font-medium text-gray-700">Expiry Date</label>
                                    <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="cvv" class="block text-sm font-medium text-gray-700">CVV</label>
                                    <input type="text" id="cvv" name="cvv" placeholder="123"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="cardholder_name" class="block text-sm font-medium text-gray-700">Cardholder Name</label>
                                    <input type="text" id="cardholder_name" name="cardholder_name" placeholder="John Doe"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                            </div>
                        </div>

                        <!-- Bank Transfer Details (hidden by default) -->
                        <div id="bankTransferDetails" class="space-y-4" style="display: none;">
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <h4 class="font-medium text-blue-900">Bank Transfer Instructions</h4>
                                <div class="mt-2 text-sm text-blue-800">
                                    <p><strong>Account Name:</strong> HSL LABS LLC</p>
                                    <p><strong>Account Number:</strong> 1234567890</p>
                                    <p><strong>Routing Number:</strong> 021000021</p>
                                    <p><strong>Amount:</strong> ${{ number_format($finalTotal, 2) }}</p>
                                    <p><strong>Reference:</strong> REN-{{ $patient->id }}-{{ time() }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Check Details (hidden by default) -->
                        <div id="checkDetails" class="space-y-4" style="display: none;">
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <h4 class="font-medium text-green-900">Check Payment Instructions</h4>
                                <div class="mt-2 text-sm text-green-800">
                                    <p>Please make your check payable to:</p>
                                    <p><strong>HSL LABS LLC</strong></p>
                                    <p><strong>Amount:</strong> ${{ number_format($finalTotal, 2) }}</p>
                                    <p><strong>Memo:</strong> Subscription Renewal - {{ $patient->name }}</p>
                                    <p class="mt-2">Mail to: HSL LABS, 123 Medical Drive, Suite 100, City, State 12345</p>
                                </div>
                            </div>
                        </div>

                        <!-- Billing Address -->
                        <div class="border-t pt-6">
                            <h4 class="text-md font-medium text-gray-900 mb-4">Billing Address</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="billing_address" class="block text-sm font-medium text-gray-700">Address</label>
                                    <input type="text" id="billing_address" name="billing_address" value="{{ $patient->address }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="billing_city" class="block text-sm font-medium text-gray-700">City</label>
                                    <input type="text" id="billing_city" name="billing_city" value="{{ $patient->city }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="billing_state" class="block text-sm font-medium text-gray-700">State</label>
                                    <input type="text" id="billing_state" name="billing_state" value="{{ $patient->state }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="billing_zip" class="block text-sm font-medium text-gray-700">ZIP Code</label>
                                    <input type="text" id="billing_zip" name="billing_zip" value="{{ $patient->zip_code }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="border-t pt-6">
                            <label class="flex items-start">
                                <input type="checkbox" id="terms_accepted" name="terms_accepted" class="mt-1 mr-3" required>
                                <span class="text-sm text-gray-600">
                                    I agree to the <a href="#" class="text-blue-600 hover:text-blue-800">Terms and Conditions</a> 
                                    and <a href="#" class="text-blue-600 hover:text-blue-800">Privacy Policy</a>. 
                                    I understand that this is a subscription renewal payment.
                                </span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end space-x-3 pt-6">
                            <a href="{{ route('patient.profile.edit') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                                Process Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Handle payment method changes
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                // Hide all payment details
                document.getElementById('creditCardDetails').style.display = 'none';
                document.getElementById('bankTransferDetails').style.display = 'none';
                document.getElementById('checkDetails').style.display = 'none';
                
                // Show selected payment method details
                if (this.value === 'credit_card') {
                    document.getElementById('creditCardDetails').style.display = 'block';
                } else if (this.value === 'bank_transfer') {
                    document.getElementById('bankTransferDetails').style.display = 'block';
                } else if (this.value === 'check') {
                    document.getElementById('checkDetails').style.display = 'block';
                }
            });
        });

        // Handle form submission
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!document.getElementById('terms_accepted').checked) {
                alert('Please accept the terms and conditions to continue.');
                return;
            }
            
            // Here you would integrate with a payment processor like Stripe, PayPal, etc.
            // For now, we'll just show a success message
            alert('Payment processing would be handled by your payment processor. This is a demo.');
        });
    </script>
</x-app-layout>

@extends('layouts.app')

@section('title', 'My Wallet - RikshawBD')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">My Wallet</h1>
        
        <!-- Wallet Balance Card -->
        <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-lg shadow-lg p-6 mb-8 text-white">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-green-100 mb-2">Available Balance</p>
                    <p class="text-4xl font-bold mb-4">৳{{ number_format($wallet->balance, 2) }}</p>
                    <div class="flex space-x-4">
                        <button onclick="showAddMoneyModal()" class="bg-white text-green-600 px-4 py-2 rounded-md font-medium hover:bg-green-50 transition">
                            <i class="fas fa-plus mr-2"></i>Add Money
                        </button>
                        <button onclick="showWithdrawModal()" class="bg-green-800 text-white px-4 py-2 rounded-md font-medium hover:bg-green-900 transition">
                            <i class="fas fa-money-bill-wave mr-2"></i>Withdraw
                        </button>
                    </div>
                </div>
                <div class="text-right">
                    <i class="fas fa-wallet text-5xl text-green-200"></i>
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">This Month Added</p>
                        <p class="text-2xl font-bold text-green-600">+৳{{ number_format($stats['this_month_added'], 2) }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-arrow-up text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">This Month Spent</p>
                        <p class="text-2xl font-bold text-red-600">-৳{{ number_format($stats['this_month_spent'], 2) }}</p>
                    </div>
                    <div class="bg-red-100 p-3 rounded-full">
                        <i class="fas fa-arrow-down text-red-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Reward Points</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $wallet->points }}</p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <i class="fas fa-star text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Transaction History -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800">Transaction History</h2>
                    <div class="flex space-x-2">
                        <select id="filterType" onchange="filterTransactions()" class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="all">All Types</option>
                            <option value="add">Add Money</option>
                            <option value="spend">Spend Money</option>
                            <option value="refund">Refund</option>
                            <option value="reward">Reward</option>
                        </select>
                        <button onclick="exportTransactions()" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-md text-sm hover:bg-gray-200">
                            <i class="fas fa-download mr-1"></i>Export
                        </button>
                    </div>
                </div>
            </div>
            
            @if($transactions->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($transactions as $transaction)
                        <div class="p-6 hover:bg-gray-50 transaction-item" data-type="{{ $transaction->type }}">
                            <div class="flex justify-between items-start">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center
                                            @if($transaction->type == 'add') bg-green-100
                                            @elseif($transaction->type == 'spend') bg-red-100
                                            @elseif($transaction->type == 'refund') bg-blue-100
                                            @else bg-yellow-100
                                            @endif">
                                            <i class="fas 
                                                @if($transaction->type == 'add') fa-plus text-green-600
                                                @elseif($transaction->type == 'spend') fa-minus text-red-600
                                                @elseif($transaction->type == 'refund') fa-undo text-blue-600
                                                @else fa-gift text-yellow-600
                                                @endif"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $transaction->description }}</p>
                                        <p class="text-sm text-gray-500">{{ $transaction->created_at->format('M d, Y h:i A') }}</p>
                                        @if($transaction->reference_id)
                                            <p class="text-xs text-gray-400">Ref: {{ $transaction->reference_id }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-semibold
                                        @if($transaction->type == 'add' || $transaction->type == 'refund') text-green-600
                                        @elseif($transaction->type == 'spend') text-red-600
                                        @else text-yellow-600
                                        @endif">
                                        @if($transaction->type == 'add' || $transaction->type == 'refund')+@endif
                                        @if($transaction->type == 'spend')-@endif
                                        ৳{{ number_format($transaction->amount, 2) }}
                                    </p>
                                    <p class="text-sm text-gray-500">Balance: ৳{{ number_format($transaction->balance_after, 2) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                    <div class="flex-1 flex justify-between sm:hidden">
                        @if($transactions->currentPage() > 1)
                            <a href="{{ $transactions->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                Previous
                            </a>
                        @endif
                        
                        @if($transactions->hasMorePages())
                            <a href="{{ $transactions->nextPageUrl() }}" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                Next
                            </a>
                        @endif
                    </div>
                    
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Showing <span class="font-medium">{{ $transactions->firstItem() }}</span> to <span class="font-medium">{{ $transactions->lastItem() }}</span> of <span class="font-medium">{{ $transactions->total() }}</span> results
                            </p>
                        </div>
                        <div>
                            {{ $transactions->links() }}
                        </div>
                    </div>
                </div>
            @else
                <div class="p-12 text-center">
                    <i class="fas fa-wallet text-gray-400 text-5xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No transactions yet</h3>
                    <p class="text-gray-500 mb-4">Add money to your wallet to get started.</p>
                    <button onclick="showAddMoneyModal()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                        Add Money Now
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Money Modal -->
<div id="addMoneyModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Add Money to Wallet</h3>
            <button onclick="hideAddMoneyModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form action="{{ route('user.wallet.add-money') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Amount (BDT)</label>
                    <input type="number" id="amount" name="amount" step="0.01" min="10" max="10000" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                    @error('amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                    <select id="payment_method" name="payment_method" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                        <option value="">Select Payment Method</option>
                        <option value="bkash">bKash</option>
                        <option value="nagad">Nagad</option>
                        <option value="rocket">Rocket</option>
                        <option value="bank">Bank Transfer</option>
                        <option value="card">Credit/Debit Card</option>
                    </select>
                    @error('payment_method')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="hideAddMoneyModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Add Money
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Withdraw Money Modal -->
<div id="withdrawModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Withdraw Money</h3>
            <button onclick="hideWithdrawModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form action="{{ route('user.wallet.withdraw') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="withdraw_amount" class="block text-sm font-medium text-gray-700 mb-1">Amount (BDT)</label>
                    <input type="number" id="withdraw_amount" name="amount" step="0.01" min="50" max="{{ $wallet->balance }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                    <p class="text-xs text-gray-500 mt-1">Available balance: ৳{{ number_format($wallet->balance, 2) }}</p>
                    @error('amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="withdraw_method" class="block text-sm font-medium text-gray-700 mb-1">Withdrawal Method</label>
                    <select id="withdraw_method" name="withdrawal_method" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                        <option value="">Select Method</option>
                        <option value="bkash">bKash</option>
                        <option value="nagad">Nagad</option>
                        <option value="rocket">Rocket</option>
                        <option value="bank">Bank Transfer</option>
                    </select>
                    @error('withdrawal_method')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                    <input type="text" id="account_number" name="account_number" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                    @error('account_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="hideWithdrawModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Withdraw
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@section('scripts')
<script>
    function showAddMoneyModal() {
        document.getElementById('addMoneyModal').classList.remove('hidden');
        document.getElementById('addMoneyModal').classList.add('flex');
    }
    
    function hideAddMoneyModal() {
        document.getElementById('addMoneyModal').classList.add('hidden');
        document.getElementById('addMoneyModal').classList.remove('flex');
    }
    
    function showWithdrawModal() {
        document.getElementById('withdrawModal').classList.remove('hidden');
        document.getElementById('withdrawModal').classList.add('flex');
    }
    
    function hideWithdrawModal() {
        document.getElementById('withdrawModal').classList.add('hidden');
        document.getElementById('withdrawModal').classList.remove('flex');
    }
    
    function filterTransactions() {
        const filterType = document.getElementById('filterType').value;
        const transactions = document.querySelectorAll('.transaction-item');
        
        transactions.forEach(transaction => {
            if (filterType === 'all' || transaction.dataset.type === filterType) {
                transaction.style.display = 'block';
            } else {
                transaction.style.display = 'none';
            }
        });
    }
    
    function exportTransactions() {
        window.location.href = '{{ route('user.wallet.export') }}';
    }
</script>
@endsection
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Vendors') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th class="px-6 py-3">Vendor</th>
                                <th class="px-6 py-3">Store</th>
                                <th class="px-6 py-3">Region</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vendors as $vendor)
                                <tr class="bg-white border-b">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900">{{ $vendor->user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $vendor->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4">{{ $vendor->store_name }}</td>
                                    <td class="px-6 py-4">{{ $vendor->region ?? '—' }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $vendor->status === 'approved' ? 'bg-green-100 text-green-800' : ($vendor->status === 'suspended' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ ucfirst($vendor->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <form action="{{ route('admin.vendors.update', $vendor) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                <option value="pending" {{ $vendor->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="approved" {{ $vendor->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="suspended" {{ $vendor->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                            </select>
                                            <button type="submit" class="text-indigo-600 hover:text-indigo-900 font-semibold">Update</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $vendors->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

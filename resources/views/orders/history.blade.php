@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">

    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        Riwayat Pembelian
    </h1>

    @if($orders->count() > 0)

        <div class="bg-white rounded-xl shadow overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-700">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Order ID</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr class="border-t hover:bg-gray-50 transition">

                            <td class="px-6 py-4 font-medium">
                                #{{ $order->id }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </td>

                            <td class="px-6 py-4">
                                @if($order->status === 'pending')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                        Pending
                                    </span>
                                @elseif($order->status === 'completed')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        Selesai
                                    </span>
                                @elseif($order->status === 'cancelled')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        Dibatalkan
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-200 text-gray-700">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('orders.show', $order->id) }}"
                                    class="inline-block px-4 py-2 text-xs font-semibold text-white bg-indigo-600 rounded hover:bg-indigo-700 transition">
                                    Detail
                                </a>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else
        <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
            Belum ada pesanan.
        </div>
    @endif

</div>
@endsection

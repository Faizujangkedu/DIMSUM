@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">🧾 Daftar Orders</h1>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="px-6 py-4 border-b">
            <div class="flex justify-between items-center">
                <div class="text-gray-700 font-semibold">Orders</div>
                <div class="text-sm text-gray-500">Total: {{ $orders->total() ?? $orders->count() }}</div>
            </div>
        </div>

        <div class="p-4 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-600 uppercase text-xs">
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3">User</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $order->code }}</td>
                        <td class="px-4 py-3">{{ $order->user->name ?? 'Guest' }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($order->total,0,',','.') }}</td>
                        <td class="px-4 py-3">
                            <span id="status-badge-{{ $order->id }}" class="px-3 py-1 rounded-full text-xs
                                @if($order->status=='pending') bg-yellow-100 text-yellow-800
                                @elseif($order->status=='processing') bg-blue-100 text-blue-800
                                @elseif($order->status=='completed') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-center">
                            <button onclick="viewDetail({{ $order->id }})" class="px-3 py-1 bg-indigo-600 text-white rounded mr-2 text-sm">View</button>

                            <select onchange="updateStatus({{ $order->id }}, this.value)" class="border rounded px-2 py-1 text-sm">
                                <option value="">Change status</option>
                                <option value="processing">Processing</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-500">Belum ada order</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t">
            {{ $orders->links() }}
        </div>
    </div>
</div>

<!-- Modal -->
<div id="orderModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg w-96 p-5 shadow-lg">
        <div class="flex justify-between items-center">
            <h3 class="font-semibold">Order Detail</h3>
            <button onclick="closeModal()" class="text-gray-500">✕</button>
        </div>
        <div id="orderDetail" class="mt-3 text-sm text-gray-700"></div>
        <div class="mt-4 text-right">
            <button onclick="closeModal()" class="px-4 py-2 bg-gray-200 rounded">Close</button>
        </div>
    </div>
</div>

<script>
function viewDetail(id) {
    fetch("{{ url('/admin/orders') }}/" + id)
        .then(res => res.json())
        .then(data => {
            const items = data.items.map(i => `<li>${i.menu_name} - ${i.qty} x Rp${Number(i.price).toLocaleString()}</li>`).join('');
            document.getElementById('orderDetail').innerHTML = `
                <p><strong>Invoice:</strong> ${data.code}</p>
                <p><strong>Customer:</strong> ${data.user_name}</p>
                <p><strong>Payment:</strong> ${data.payment_method}</p>
                <p><strong>Status:</strong> ${data.status}</p>
                <p><strong>Total:</strong> Rp${data.total}</p>
                <p><strong>Tanggal:</strong> ${data.created_at}</p>
                <p class="mt-2"><strong>Items:</strong></p>
                <ul class="list-disc ml-5">${items}</ul>
            `;
            const modal = document.getElementById('orderModal');
            modal.classList.remove('hidden'); modal.classList.add('flex');
        })
        .catch(err => Swal.fire('Error', 'Gagal mengambil detail order', 'error'));
}

function closeModal() {
    const modal = document.getElementById('orderModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function updateStatus(id, status) {
    if (!status) return;
    fetch("{{ url('/admin/orders') }}/" + id + "/status", {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ status })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const badge = document.getElementById('status-badge-' + id);
            badge.textContent = status.charAt(0).toUpperCase() + status.slice(1);
            // update badge style quickly
            badge.className = 'px-3 py-1 rounded-full text-xs ' +
              (status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
               status === 'processing' ? 'bg-blue-100 text-blue-800' :
               status === 'completed' ? 'bg-green-100 text-green-800' :
               'bg-red-100 text-red-800');
            Swal.fire('Success','Status updated','success');
        } else {
            Swal.fire('Error','Gagal update status','error');
        }
    })
    .catch(() => Swal.fire('Error','Gagal menyambung ke server','error'));
}
</script>
@endsection

@props(['status'])

<span @class([
    'px-2 py-1 text-xs rounded-full whitespace-nowrap',
    'bg-yellow-100 text-yellow-800' => $status === \App\Enums\OrderStatus::Pending,
    'bg-blue-100 text-blue-800' => $status === \App\Enums\OrderStatus::Approved,
    'bg-purple-100 text-purple-800' => $status === \App\Enums\OrderStatus::Packed,
    'bg-indigo-100 text-indigo-800' => $status === \App\Enums\OrderStatus::Shipped,
    'bg-green-100 text-green-800' => $status === \App\Enums\OrderStatus::Delivered,
    'bg-orange-100 text-orange-800' => $status === \App\Enums\OrderStatus::Returned,
    'bg-gray-200 text-gray-600' => $status === \App\Enums\OrderStatus::Cancelled,
])>{{ ucfirst($status->value) }}</span>

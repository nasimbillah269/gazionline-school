{{-- Orders table. $list = orders to show. --}}
@php
    $bnd      = fn ($n) => \App\Support\GosText::banglaDigits($n);
    $money    = fn ($n) => '৳' . \App\Support\GosText::banglaDigits(number_format((float) $n));
    $statusBn = ['pending' => 'যাচাই চলছে', 'confirmed' => 'নিশ্চিত', 'hold' => 'হোল্ডে আছে', 'cancelled' => 'বাতিল'];
    $methodBn = ['bkash' => 'বিকাশ', 'nagad' => 'নগদ', 'rocket' => 'রকেট', 'bank' => 'ব্যাংক', 'cod' => 'ক্যাশ অন ডেলিভারি'];
@endphp
@if($list->isEmpty())
    <p class="dash-empty" data-i18n="noOrders">তুমি এখনো কোনো অর্ডার করোনি।</p>
@else
    <div class="routine-table">
        <table>
            <thead>
                <tr><th data-i18n="thOrder">অর্ডার</th><th data-i18n="thCourses">কোর্স</th><th data-i18n="thTotal">মোট</th><th data-i18n="thStatus">অবস্থা</th></tr>
            </thead>
            <tbody>
                @foreach($list as $order)
                    <tr>
                        <td><strong>#{{ $order->invoice }}</strong><small>{{ $bnd($order->created_at->format('d/m/Y')) }}</small></td>
                        <td>{{ $order->items->pluck('title')->implode(', ') }}</td>
                        <td><strong>{{ $money($order->total) }}</strong><small>{{ $methodBn[$order->payment_method] ?? $order->methodName() }}</small></td>
                        <td><span class="dash-status dash-status--{{ $order->status }}">{{ $statusBn[$order->status] ?? $order->status }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

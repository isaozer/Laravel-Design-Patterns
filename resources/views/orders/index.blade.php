<!doctype html>
<html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sipariş ve ödeme demo</title>
<style>body{font:16px system-ui;background:#f4f7fb;color:#16243a;margin:0}.wrap{max-width:920px;margin:48px auto;padding:0 20px}.card{background:white;border:1px solid #dbe4ef;border-radius:16px;padding:24px;margin:18px 0;box-shadow:0 8px 24px #17345a0c}h1{margin-bottom:4px}.muted{color:#61728a}label{display:block;font-weight:600;margin:14px 0 6px}input,select,button{font:inherit;padding:11px 12px;border:1px solid #cbd6e4;border-radius:8px;width:100%;box-sizing:border-box}button{background:#1e5eff;color:white;border:0;margin-top:18px;font-weight:700;cursor:pointer}table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:12px;border-bottom:1px solid #e7edf4}.notice{background:#e7f8ee;border:1px solid #b5e5c7;padding:14px;border-radius:8px}.errors{color:#a32121}</style></head><body><main class="wrap">
<h1>Sipariş ve ödeme demosu</h1><p class="muted">Strategy · Repository · Observer / Laravel</p>
@if(session('status'))<p class="notice">{{ session('status') }}</p>@endif
@if($errors->any())<div class="card errors"><strong>Form hataları</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<section class="card"><h2>Yeni sipariş</h2><form method="post" action="{{ route('orders.store') }}">@csrf
<label for="name">Ad soyad</label><input id="name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="120">
<label for="email">E-posta</label><input id="email" type="email" name="customer_email" value="{{ old('customer_email') }}" required>
<label for="amount">Tutar (TL)</label><input id="amount" type="number" name="amount" step="0.01" min="0.01" value="{{ old('amount', '250.00') }}" required>
<label for="method">Ödeme yöntemi</label><select id="method" name="payment_method">@foreach($methods as $method)<option value="{{ $method['key'] }}">{{ $method['label'] }}</option>@endforeach</select>
<button type="submit">Siparişi oluştur</button></form></section>
<section class="card"><h2>Siparişler</h2><table><thead><tr><th>#</th><th>Müşteri</th><th>Tutar</th><th>Yöntem</th><th>Durum</th><th>Referans</th></tr></thead><tbody>
@forelse($orders as $order)<tr><td>{{ $order->id }}</td><td>{{ $order->customer_name }}<br><small>{{ $order->customer_email }}</small></td><td>{{ number_format((float)$order->amount, 2, ',', '.') }} TL</td><td>{{ $order->payment_method }}</td><td>{{ $order->payment_status }}</td><td>{{ $order->payment_reference }}</td></tr>@empty<tr><td colspan="6" class="muted">Henüz sipariş yok.</td></tr>@endforelse
</tbody></table></section></main></body></html>

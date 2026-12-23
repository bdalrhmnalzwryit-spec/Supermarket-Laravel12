<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', '���� ����� �����������') | ���������</title>
    <style>
        :root{--green:#16794b;--green2:#e9f6ef;--dark:#18352a;--muted:#718078;--line:#e5ece8;--bg:#f5f8f6;--red:#b42318;--amber:#9a6700}
        *{box-sizing:border-box}body{margin:0;background:var(--bg);color:#23352c;font-family:Tahoma,Arial,sans-serif;font-size:14px;line-height:1.65}
        a{color:var(--green);text-decoration:none}a:hover{text-decoration:underline}.topbar{background:#fff;border-bottom:1px solid var(--line);padding:13px 22px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;position:sticky;top:0;z-index:10}
        .brand{font-weight:800;color:var(--dark);font-size:19px}.brand span{color:var(--green)}.nav{display:flex;gap:7px;flex-wrap:wrap}.nav a{padding:7px 11px;border-radius:9px;color:#53645b;font-weight:600}.nav a.active,.nav a:hover{background:var(--green2);color:var(--green);text-decoration:none}
        .container{max-width:1250px;margin:26px auto;padding:0 18px}.page-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:18px}.page-head h1{font-size:23px;margin:0;color:var(--dark)}.muted{color:var(--muted)}
        .grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}.grid.two{grid-template-columns:repeat(2,minmax(0,1fr))}.card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:18px;box-shadow:0 3px 12px rgba(21,54,39,.035);margin-bottom:16px}.stat-label{color:var(--muted);font-size:13px}.stat-value{font-weight:800;font-size:25px;color:var(--dark);margin-top:5px}.stat-icon{font-size:22px;float:left}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;border:0;border-radius:9px;padding:9px 14px;background:var(--green);color:#fff;font-weight:700;font-family:inherit;font-size:13px;cursor:pointer}.btn:hover{background:#105e39;color:#fff;text-decoration:none}.btn.secondary{background:#edf3ef;color:#365246}.btn.danger{background:#fff0ef;color:var(--red)}.btn.small{padding:5px 9px;font-size:12px}
        .table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;white-space:nowrap}th,td{padding:11px 10px;text-align:right;border-bottom:1px solid var(--line)}th{color:#63736a;background:#f8faf9;font-size:12px}tbody tr:hover{background:#fbfdfc}.actions{display:flex;gap:6px;align-items:center}.inline{display:inline}
        input,select,textarea{width:100%;border:1px solid #d9e3dd;border-radius:9px;padding:10px 11px;background:#fff;color:#24362d;font-family:inherit;font-size:13px;outline:none}input:focus,select:focus,textarea:focus{border-color:#65a987;box-shadow:0 0 0 3px rgba(22,121,75,.09)}label{display:block;font-weight:700;margin:0 0 6px;color:#40554a}.field{margin-bottom:14px}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.form-actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:8px}
        .alert{padding:11px 14px;border-radius:10px;margin-bottom:14px}.alert.success{background:#eaf7ef;color:#17633c}.alert.error{background:#fff0ef;color:#a52b22}.errors{color:var(--red);margin:5px 0 0;padding-right:18px}.badge{display:inline-block;border-radius:20px;padding:3px 9px;font-size:11px;font-weight:700;background:#edf3ef;color:#456153}.badge.warn{background:#fff5dc;color:#8a5b00}.badge.danger{background:#fff0ef;color:#a52b22}.badge.good{background:#e8f7ed;color:#17633c}
        .toolbar{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.toolbar form{display:flex;gap:8px;flex:1;min-width:230px}.toolbar input{max-width:320px}.empty{text-align:center;color:var(--muted);padding:25px}.pagination{margin-top:15px}.pagination nav{display:flex;justify-content:space-between}.pagination p{color:var(--muted)}
        .item-row{display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:8px;align-items:end;padding:10px 0;border-bottom:1px solid var(--line)}.totals{max-width:360px;margin-right:auto}.total-line{display:flex;justify-content:space-between;padding:6px 0}.total-line.grand{font-size:18px;font-weight:800;border-top:1px solid var(--line);margin-top:5px;padding-top:12px}
        .footer{text-align:center;padding:20px;color:#89978f;font-size:12px}.print-only{display:none}
        @media(max-width:850px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}.topbar{position:static}.container{margin-top:18px}}
        @media(max-width:560px){.grid,.grid.two,.form-grid{grid-template-columns:1fr}.container{padding:0 11px}.item-row{grid-template-columns:1fr 1fr}.item-row .product-field{grid-column:1/-1}.topbar{padding:12px}.page-head h1{font-size:20px}}
        @media print{body{background:#fff}.topbar,.no-print,.footer{display:none!important}.container{max-width:none;margin:0;padding:0}.card{box-shadow:none;border:0}.print-only{display:block}}
    </style>
    @stack('styles')
</head>
<body>
<header class="topbar no-print">
    <a class="brand" href="{{ route('dashboard') }}">?? <span>���������</span> <small class="muted">| ���� �������</small></a>
    <nav class="nav">
        <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">��������</a>
        <a class="{{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">��������</a>
        <a class="{{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">�������</a>
        <a class="{{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}">��������</a>
        <a class="{{ request()->routeIs('purchases.*') ? 'active' : '' }}" href="{{ route('purchases.index') }}">���������</a>
        <a class="{{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">�������</a>
        <a class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">��������</a>
        <a class="{{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">��������</a>
    </nav>
</header>
<main class="container">
    @if(session('success'))<div class="alert success">? {{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert error">?? {{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert error"><strong>���� ������ ��������:</strong><ul class="errors">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
<footer class="footer">���� ����� ����������� � Laravel 12</footer>
@stack('scripts')
</body>
</html>

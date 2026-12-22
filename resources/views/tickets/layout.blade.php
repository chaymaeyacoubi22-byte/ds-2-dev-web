<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HelpDesk Express')</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f4f7fb;color:#182230;font-family:Arial,sans-serif}.top{background:#173b63;color:white;padding:20px 7%;display:flex;justify-content:space-between;align-items:center}.top a{color:white;text-decoration:none}.container{max-width:1050px;margin:38px auto;padding:0 20px}.head{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}h1{margin:0;font-size:28px}.btn{display:inline-block;background:#1769aa;color:white;padding:11px 16px;border:0;border-radius:7px;text-decoration:none;cursor:pointer;font-size:14px}.btn.secondary{background:#526579}.card{background:white;border:1px solid #e2e8f0;border-radius:12px;padding:22px;margin-bottom:18px;box-shadow:0 3px 12px #1c35510a}table{width:100%;border-collapse:collapse;background:white;border-radius:12px;overflow:hidden}th,td{text-align:left;padding:15px;border-bottom:1px solid #e8edf3}th{background:#edf3f8;color:#43566b;font-size:13px}.badge{padding:5px 9px;border-radius:20px;background:#e8eef5;font-size:12px}.high{background:#fee2e2;color:#a61b1b}.normal{background:#fef3c7;color:#854d0e}.low{background:#dcfce7;color:#166534}.success{padding:12px;background:#dcfce7;color:#166534;border-radius:7px;margin-bottom:18px}.errors{padding:12px;background:#fee2e2;color:#991b1b;border-radius:7px;margin-bottom:18px}label{display:block;margin:15px 0 7px;font-weight:bold}input,textarea,select{width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:7px;font:inherit}textarea{min-height:130px} .muted{color:#64748b}.activity{border-left:3px solid #1769aa;padding:8px 0 8px 15px;margin:12px 0}
    </style>
</head>
<body>
<header class="top"><a href="{{ route('tickets.index') }}"><strong>HelpDesk Express</strong></a><span>Gestion des demandes</span></header>
<main class="container">
    @if(session('success'))<div class="success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="errors"><strong>Veuillez corriger les erreurs :</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
</body>
</html>

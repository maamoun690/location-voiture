<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Connexion</title>
<style>
 body{font-family:Arial,sans-serif;background:#f4f6f8;display:flex;justify-content:center;align-items:center;min-height:100vh;margin:0}
 .box{background:#fff;padding:28px;border-radius:8px;width:340px;box-shadow:0 2px 8px rgba(0,0,0,.1)}
 h1{margin-top:0;font-size:20px}
 label{display:block;margin-top:12px;font-weight:bold}
 input[type=email],input[type=password]{width:100%;padding:8px;margin-top:4px;box-sizing:border-box}
 .btn{width:100%;margin-top:16px;padding:10px;background:#16a34a;color:#fff;border:0;border-radius:4px;font-size:15px;cursor:pointer}
 .errors{background:#fee2e2;padding:10px;border-radius:4px;margin-bottom:12px}
</style>
</head>
<body>
<div class="box">
 @if($lg = \App\Support\Logo::url())<img src="{{ $lg }}" alt="Logo" style="max-width:100%;max-height:90px;display:block;margin:0 auto 14px">@else<h1>Location de voitures</h1>@endif
 @if($errors->any())
  <div class="errors">{{ $errors->first() }}</div>
 @endif
 <form method="POST" action="{{ route('login') }}">
  @csrf
  <label>Email</label>
  <input type="email" name="email" value="{{ old('email') }}" autofocus>
  <label>Mot de passe</label>
  <input type="password" name="password">
  <label style="font-weight:normal"><input type="checkbox" name="remember" value="1"> Se souvenir de moi</label>
  <button class="btn">Se connecter</button>
 </form>
</div>
</body>
</html>
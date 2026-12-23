<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول | سوبرماركت</title>
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:linear-gradient(135deg,#e8f5ed,#f7faf8);font-family:Tahoma,Arial,sans-serif;color:#18352a}.card{width:min(420px,calc(100% - 32px));background:white;padding:32px;border:1px solid #e1ebe5;border-radius:20px;box-shadow:0 16px 50px #174b2c13}.logo{font-size:32px;text-align:center;margin-bottom:8px}.title{text-align:center;font-size:23px;margin:0}.sub{text-align:center;color:#708078;margin:8px 0 26px}label{display:block;font-weight:bold;margin-bottom:7px}input{width:100%;padding:12px;border:1px solid #d7e2db;border-radius:9px;font:inherit;margin:0 0 16px}button{width:100%;border:0;border-radius:9px;background:#16794b;color:white;font:bold 15px Tahoma;padding:13px;cursor:pointer}.err{color:#b42318;font-size:13px;margin:-10px 0 14px}.remember{display:flex;align-items:center;gap:8px;font-size:13px;color:#52645a}.remember input{width:auto;margin:0 0 14px}
    </style>
</head>
<body><main class="card"><div class="logo">🛒</div><h1 class="title">مرحباً بك</h1><p class="sub">سجّل الدخول إلى نظام إدارة السوبرماركت</p>
    <?php if($errors->any()): ?><p class="err"><?php echo e($errors->first()); ?></p><?php endif; ?>
    <form method="post" action="<?php echo e(route('login.store')); ?>"><?php echo csrf_field(); ?>
        <label for="email">البريد الإلكتروني</label><input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="username">
        <label for="password">كلمة المرور</label><input id="password" name="password" type="password" required autocomplete="current-password">
        <label class="remember"><input type="checkbox" name="remember" value="1"> تذكرني على هذا الجهاز</label>
        <button type="submit">تسجيل الدخول</button>
    </form>
</main></body></html>
<?php /**PATH C:\Laravel\Supermarket-Laravel12\resources\views\auth\login.blade.php ENDPATH**/ ?>
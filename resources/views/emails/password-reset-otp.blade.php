<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Tahoma, Arial, sans-serif; background:#f5f6f8; padding:24px; direction:rtl; text-align:right;">
    <div style="max-width:520px; margin:0 auto; background:#ffffff; border:1px solid #e2e5e9; border-radius:10px; padding:28px;">
        <h2 style="margin-top:0; color:#002623;">منصة الثقافة المؤسسية</h2>
        <p style="color:#333; line-height:1.7;">
            تلقينا طلباً لإعادة تعيين كلمة المرور الخاصة بحسابك. استخدم الرمز التالي لإتمام العملية:
        </p>

        <div style="text-align:center; margin:24px 0;">
            <span style="display:inline-block; font-size:28px; font-weight:bold; letter-spacing:8px; padding:14px 28px; background:#f0f4f3; color:#002623; border-radius:8px; border:1px dashed #002623;">
                {{ $otp }}
            </span>
        </div>

        <p style="color:#555; font-size:14px;">
            صلاحية هذا الرمز <strong>{{ $expiresInMinutes }} دقائق</strong> فقط. إذا لم تطلب تغيير كلمة المرور، يمكنك تجاهل هذه الرسالة.
        </p>
    </div>
</body>
</html>

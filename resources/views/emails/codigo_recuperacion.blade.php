<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Código de recuperación</title>
</head>
<body style="margin:0;padding:0;background:#f5f0eb;font-family:'Georgia',serif;">
  <table width="100%" cellpadding="0" cellspacing="0">
    <tr>
      <td align="center" style="padding:40px 20px;">
        <table width="480" cellpadding="0" cellspacing="0"
               style="background:#ffffff;border-radius:10px;border:1px solid #D8CBB8;overflow:hidden;">

          <!-- Header -->
          <tr>
            <td style="background:#6F4E37;padding:24px;text-align:center;">
              <h1 style="color:#FBF7F0;margin:0;font-size:22px;letter-spacing:1px;">
                ☕ Agro Pro — Café Control
              </h1>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:32px 36px;">
              <p style="color:#3D2B1F;font-size:16px;margin:0 0 12px;">
                Hola, <strong>{{ $nombre }}</strong> 👋
              </p>
              <p style="color:#3D2B1F;font-size:15px;margin:0 0 24px;">
                Recibimos una solicitud para recuperar tu contraseña. Tu código de verificación es:
              </p>

              <!-- Código -->
              <div style="background:#FBF7F0;border:1px solid #D8CBB8;border-radius:8px;
                          text-align:center;padding:20px;margin-bottom:24px;">
                <span style="font-size:40px;font-weight:bold;letter-spacing:12px;color:#6F4E37;">
                  {{ $codigo }}
                </span>
              </div>

              <p style="color:#888;font-size:13px;margin:0 0 8px;">
                ⏱ Este código expira en <strong>10 minutos</strong>.
              </p>
              <p style="color:#888;font-size:13px;margin:0;">
                Si no solicitaste este código, podés ignorar este mensaje de forma segura.
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#F5EFE8;padding:16px;text-align:center;
                       border-top:1px solid #D8CBB8;">
              <p style="color:#8B6F4E;font-size:12px;margin:0;">
                © {{ date('Y') }} Agro Pro Café Control — Todos los derechos reservados.
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\CodigoRecuperacionMail;
use App\Models\CodigoRecuperacion;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;

class RecuperarController extends Controller
{
    // ── Vista: formulario de recuperación ────────────────────
    public function showForm()
    {
        return view('auth.recuperar');
    }

    // ── Vista: formulario de verificación de código ──────────
    public function showVerificar()
    {
        return view('auth.verificar');
    }

    // ── Vista: formulario de nueva contraseña ────────────────
    public function showNuevaContrasena()
    {
        if (!session('reset_usuario_id')) {
            return redirect()->route('recuperar')->with('error', 'Sesión expirada. Iniciá el proceso nuevamente.');
        }
        return view('auth.nueva_contrasena');
    }

    // ── POST: enviar código por correo o SMS ─────────────────
    public function enviarCodigo(Request $request)
    {
        $request->validate([
            'metodo' => 'required|in:email,telefono',
            'valor'  => 'required|string',
        ]);

        $metodo = $request->metodo;
        $valor  = trim($request->valor);

        // Buscar usuario según el método
        $campo   = $metodo === 'email' ? 'correo' : 'telefono';
        $usuario = Usuario::where($campo, $valor)->first();

        if (!$usuario) {
            return response()->json([
                'ok'  => false,
                'msg' => 'No encontramos una cuenta con ese dato.',
            ]);
        }

        // Invalidar códigos anteriores
        CodigoRecuperacion::where('usuario_id', $usuario->id)
            ->where('usado', false)
            ->update(['usado' => true]);

        // Generar nuevo código
        $codigo = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expira = Carbon::now()->addMinutes(10);

        CodigoRecuperacion::create([
            'usuario_id' => $usuario->id,
            'codigo'     => $codigo,
            'metodo'     => $metodo,
            'expira_en'  => $expira,
        ]);

        // Enviar según método
        if ($metodo === 'email') {
            Mail::to($valor)->send(new CodigoRecuperacionMail($usuario->nombre, $codigo));
        } else {
            $this->enviarSMS($valor, $codigo);
        }

        return response()->json([
            'ok'  => true,
            'msg' => 'Código enviado correctamente.',
        ]);
    }

    // ── POST: verificar el código ingresado ──────────────────
    public function verificarCodigo(Request $request)
    {
        $request->validate([
            'codigo' => 'required|digits:6',
            'valor'  => 'required|string',
            'metodo' => 'required|in:email,telefono',
        ]);

        $campo   = $request->metodo === 'email' ? 'correo' : 'telefono';
        $usuario = Usuario::where($campo, $request->valor)->first();

        if (!$usuario) {
            return response()->json(['ok' => false, 'msg' => 'Usuario no encontrado.']);
        }

        $registro = CodigoRecuperacion::where('usuario_id', $usuario->id)
            ->where('codigo', $request->codigo)
            ->where('usado', false)
            ->where('expira_en', '>', Carbon::now())
            ->latest()
            ->first();

        if (!$registro) {
            return response()->json(['ok' => false, 'msg' => 'Código incorrecto o expirado.']);
        }

        // Marcar como usado y guardar en sesión
        $registro->update(['usado' => true]);
        session(['reset_usuario_id' => $usuario->id]);

        return response()->json(['ok' => true]);
    }

    // ── POST: guardar nueva contraseña ───────────────────────
    public function guardarContrasena(Request $request)
    {
        $request->validate([
            'contrasena'         => 'required|min:8|confirmed',
            'contrasena_confirmation' => 'required',
        ], [
            'contrasena.required'   => 'La contraseña es obligatoria.',
            'contrasena.min'        => 'Debe tener al menos 8 caracteres.',
            'contrasena.confirmed'  => 'Las contraseñas no coinciden.',
        ]);

        $usuarioId = session('reset_usuario_id');

        if (!$usuarioId) {
            return redirect()->route('recuperar')->with('error', 'Sesión expirada.');
        }

        Usuario::where('id', $usuarioId)->update([
            'contrasena' => Hash::make($request->contrasena),
        ]);

        session()->forget('reset_usuario_id');

        return redirect()->route('login')->with('success', 'Contraseña actualizada correctamente. Ya podés iniciar sesión.');
    }

    // ── Envío de SMS con Twilio ───────────────────────────────
    private function enviarSMS(string $telefono, string $codigo): void
    {
        $sid    = config('services.twilio.sid');
        $token  = config('services.twilio.token');
        $from   = config('services.twilio.from');
        $numero = '+57' . preg_replace('/\D/', '', $telefono);

        $client = new \Twilio\Rest\Client($sid, $token);
        $client->messages->create($numero, [
            'from' => $from,
            'body' => "Tu código de recuperación de Agro Pro es: {$codigo}. Expira en 10 minutos.",
        ]);
    }
}

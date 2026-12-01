<?php

namespace Database\Seeders;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DatosDemostracionSeeder extends Seeder
{
    public function run(): void
    {
        $conexion = DB::connection();
        if (! app()->environment('local') || $conexion->getDriverName() !== 'mysql'
            || ! in_array($conexion->getConfig('host'), ['127.0.0.1', 'localhost'], true)
            || (int) $conexion->getConfig('port') !== 3306
            || $conexion->getDatabaseName() !== 'soporte_tecnico') {
            throw new RuntimeException('La demostración solo se carga en la base local soporte_tecnico.');
        }

        Cache::lock('soporteti-carga-demostracion', 120)->block(5, function (): void {
            $archivo = 'demostracion-soporteti.json';
            $manifiesto = Storage::exists($archivo)
                ? json_decode(Storage::get($archivo), true, 512, JSON_THROW_ON_ERROR) : [];

            $manifiesto = DB::transaction(function () use ($manifiesto): array {
                $administrador = $this->cuentaInicial('admin@soporte.test', 'Administrador', 'admin');
                $inicial = $this->cuentaInicial('usuario@soporte.test', 'Estudiante', 'user');
                $usuarios = collect([$inicial]);
                foreach ([
                    ['lucia.torres@soporte.test', 'Lucía Torres'],
                    ['mateo.rivas@soporte.test', 'Mateo Rivas'],
                    ['valeria.salas@soporte.test', 'Valeria Salas'],
                    ['diego.campos@soporte.test', 'Diego Campos'],
                    ['camila.rios@soporte.test', 'Camila Ríos'],
                ] as [$correo, $nombre]) {
                    $usuario = User::where('email', $correo)->first();
                    if (! $usuario) {
                        $usuario = new User(['name' => $nombre, 'email' => $correo]);
                        // Se reutiliza el hash de la cuenta ficticia, sin cambiar su contraseña.
                        $usuario->password = $inicial->password;
                        $usuario->role = 'user';
                        $usuario->save();
                    }
                    if ($usuario->role !== 'user') {
                        throw new RuntimeException('Una cuenta ficticia tiene un rol inesperado. No se modificó.');
                    }
                    $usuarios->push($usuario);
                }

                $casos = [
                    ['hardware', 'Monitor del laboratorio sin imagen', 'La estación 04 no muestra imagen al encender el equipo.'],
                    ['software', 'Procesador de textos no inicia', 'La aplicación del aula de informática no abre los documentos de clase.'],
                    ['red', 'Sin acceso a la plataforma educativa', 'La computadora de la biblioteca no se conecta a la plataforma de clases.'],
                    ['otros', 'Orientación para utilizar el proyector', 'Se solicita apoyo para conectar el equipo del aula al proyector.'],
                    ['hardware', 'Teclado con teclas sin respuesta', 'Varias teclas del equipo de prácticas no responden.'],
                    ['software', 'Editor de programación se cierra', 'El editor del curso se cierra al abrir el proyecto de ejemplo.'],
                    ['red', 'Conexión inalámbrica intermitente', 'La señal educativa se pierde durante las clases del segundo piso.'],
                    ['otros', 'Apoyo para una exposición académica', 'Se necesita comprobar el audio y la presentación del aula.'],
                    ['hardware', 'Impresora del aula no toma papel', 'La impresora indica falta de papel aunque la bandeja está cargada.'],
                    ['software', 'Lector de documentos muestra error', 'Los documentos de práctica no se abren en el lector instalado.'],
                    ['red', 'Equipo sin conexión por cable', 'El equipo del aula de sistemas no obtiene una dirección de red.'],
                    ['otros', 'Consulta sobre almacenamiento de trabajos', 'Se solicita orientación para guardar trabajos en la carpeta compartida.'],
                    ['hardware', 'Audio del equipo no funciona', 'Los parlantes del aula no reproducen el material de la sesión.'],
                    ['software', 'Actualización pendiente en el laboratorio', 'La aplicación académica requiere revisar una actualización pendiente.'],
                    ['red', 'Carpeta compartida no disponible', 'No se puede ingresar a los recursos del curso desde la biblioteca.'],
                ];
                $propietarios = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 1, 1, 2, 2, 2, 2, 3, 3, 3, 3, 4, 4, 4, 5, 5, 5];
                for ($indice = 0; $indice < 30; $indice++) {
                    $codigo = sprintf('DEMO-TI-%03d', $indice + 1);
                    $propietario = $usuarios[$propietarios[$indice]];
                    $identificador = $manifiesto['solicitudes'][$codigo] ?? null;
                    $guardada = $identificador ? SupportTicket::find($identificador) : null;
                    if ($guardada) {
                        if ($guardada->user_id !== $propietario->id) {
                            throw new RuntimeException('Cambió el propietario de una solicitud registrada. Se canceló la carga.');
                        }

                        continue;
                    }
                    [$categoria, $titulo, $descripcion] = $casos[$indice % count($casos)];
                    $titulo = $codigo.' · '.$titulo;
                    $solicitud = SupportTicket::where('title', $titulo)->first();
                    if ($solicitud && $solicitud->user_id !== $propietario->id) {
                        throw new RuntimeException('Existe una referencia de demostración con otro propietario.');
                    }
                    if (! $solicitud) {
                        $estado = $indice < 12 ? 'pendiente' : ($indice < 22 ? 'en proceso' : 'resuelto');
                        $creada = now()->subDays(35 - $indice)->setTime(8 + ($indice % 8), ($indice * 7) % 60);
                        $solicitud = $propietario->tickets()->make([
                            'title' => $titulo, 'description' => $descripcion, 'category' => $categoria,
                            'priority' => ['baja', 'media', 'alta'][$indice % 3], 'status' => $estado,
                        ]);
                        $solicitud->created_at = $creada;
                        $solicitud->updated_at = $estado === 'pendiente' ? $creada : $creada->copy()->addDays(1);
                        $solicitud->save();
                    }
                    $manifiesto['solicitudes'][$codigo] = $solicitud->id;
                }
                $manifiesto['administrador'] = $administrador->id;
                $manifiesto['usuarios'] = $usuarios->pluck('id')->all();

                return $manifiesto;
            });
            if (! Storage::put($archivo, json_encode($manifiesto, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR))) {
                throw new RuntimeException('Los datos se conservaron, pero no pudo guardarse el manifiesto privado.');
            }
        });
    }

    private function cuentaInicial(string $correo, string $nombre, string $rol): User
    {
        $usuario = User::where('email', $correo)->first();
        if ($usuario) {
            if ($usuario->role !== $rol) {
                throw new RuntimeException('El rol de una cuenta inicial no coincide. No se modificó.');
            }

            return $usuario;
        }
        $clave = env('DEMO_PASSWORD');
        if (! is_string($clave) || strlen($clave) < 8 || strlen($clave) > 72) {
            throw new RuntimeException('Para una instalación nueva define DEMO_PASSWORD con entre 8 y 72 bytes.');
        }
        $usuario = new User(['name' => $nombre, 'email' => $correo, 'password' => $clave]);
        $usuario->role = $rol;
        $usuario->save();

        return $usuario;
    }
}

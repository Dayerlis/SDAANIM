<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Animal;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Inscripcion;
use App\Models\SolicitudAdopcion;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function adopciones()
    {
        $animales = Animal::orderBy('Anim_id', 'desc')->get();
        return view('admin.adopciones', compact('animales'));
    }

    public function createAdopcion()
    {
        return view('admin.adopciones_create');
    }

    public function storeAdopcion(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'Anim_nombre' => 'required|string|max:100',
            'Anim_raza' => 'nullable|string|max:100',
            'Anim_edad' => 'nullable|integer',
            'Anim_foto' => 'nullable|image|max:2048'
        ]);

        $imageName = 'default.png';
        if ($request->hasFile('Anim_foto')) {
            $imageName = time() . '.' . $request->Anim_foto->extension();
            $request->Anim_foto->move(public_path('img'), $imageName);
        }

        \App\Models\Animal::create([
            'Anim_nombre' => $request->Anim_nombre,
            'Anim_raza' => $request->Anim_raza,
            'Anim_edad' => $request->Anim_edad,
            'Anim_estado' => 'Disponible',
            'Anim_foto' => $imageName
        ]);

        return redirect()->route('admin.adopciones')->with('success', '¡Mascota agregada correctamente!');
    }

    public function productos()
    {
        $productos = Producto::orderBy('prod_id', 'desc')->get();
        return view('admin.productos', compact('productos'));
    }

    public function createProducto()
    {
        return view('admin.productos_create');
    }

    public function storeProducto(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'prod_nombre' => 'required|string|max:100',
            'prod_categoria' => 'required|in:Accesorios,Alimentos,Medicamentos,Higiene,Juguetes',
            'prod_precio' => 'required|numeric|min:0',
            'prod_cantidad' => 'required|integer|min:0',
            'prod_imagen' => 'nullable|image|max:2048'
        ]);

        $imageName = 'default.png';
        if ($request->hasFile('prod_imagen')) {
            $imageName = time() . '.' . $request->prod_imagen->extension();
            $request->prod_imagen->move(public_path('img'), $imageName);
        }

        \App\Models\Producto::create([
            'prod_nombre' => $request->prod_nombre,
            'prod_categoria' => $request->prod_categoria,
            'prod_precio' => $request->prod_precio,
            'prod_cantidad' => $request->prod_cantidad,
            'prod_imagen' => $imageName
        ]);

        return redirect()->route('admin.productos')->with('success', '¡Producto agregado correctamente!');
    }

    public function citas()
    {
        $animales = Animal::all();
        $veterinarios = Usuario::where('Usu_Rol', 'Veterinario')->get();
        return view('admin.citas', compact('animales', 'veterinarios'));
    }

    public function storeCita(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'Anim_id' => 'required',
            'Usu_documento' => 'required',
            'fecha' => 'required|date',
            'motivo' => 'required|string|max:255'
        ]);

        // Guardamos usando Eloquent
        \App\Models\Cita::create([
            'Anim_id' => $request->Anim_id,
            'Usu_documento' => $request->Usu_documento,
            'Cita_fecha' => $request->fecha,
            'Cita_motivo' => $request->motivo,
            'Cita_estado' => 'Pendiente'
        ]);

        return back()->with('success', '¡La cita se programó correctamente para la fecha indicada!');
    }

    public function voluntarios()
    {
        $voluntarios = Inscripcion::where('ins_tipo_rol', 'voluntario')->get();
        return view('admin.voluntarios', compact('voluntarios'));
    }

    public function adoptantes()
    {
        $adoptantes = Usuario::where('Usu_Rol', 'adoptante')->orderBy('Usu_email', 'desc')->get();
        return view('admin.adoptantes', compact('adoptantes'));
    }

    public function veterinarios()
    {
        $veterinarios = Inscripcion::where('ins_tipo_rol', 'veterinario')->get();
        return view('admin.veterinarios', compact('veterinarios'));
    }

    public function solicitudes()
    {
        $solicitudes = \DB::select("
            SELECT s.*, seg.Segui_fecha_visita, seg.Segui_descripcion, seg.Segui_estado AS Segui_estado
            FROM solicitud_adopcion s
            LEFT JOIN seguimiento_adopcion seg ON s.Segui_id = seg.Segui_id
            WHERE s.Soli_estado = 'Pendiente' OR s.Soli_estado = 'En seguimiento'
        ");
        return view('admin.solicitudes', compact('solicitudes'));
    }

    public function citas_agendadas()
    {
        $citas = \DB::select("
            SELECT c.Cita_id, c.Cita_fecha, c.Cita_motivo, c.Cita_estado, a.Anim_nombre, u.Usu_nombre AS Veterinario_nombre
            FROM citas c
            JOIN animal a ON c.Anim_id = a.Anim_id
            JOIN usuario u ON c.Usu_documento = u.Usu_documento
            ORDER BY c.Cita_fecha DESC
        ");
        return view('admin.citas_agendadas', compact('citas'));
    }

    public function historia()
    {
        $json = Storage::exists('json/quienes.json') ? Storage::get('json/quienes.json') : '{}';
        $data = json_decode($json, true);
        if (!$data) {
            $data = ['mision' => '', 'vision' => '', 'valores' => []];
        }
        return view('admin.historia', compact('data'));
    }

    public function updateHistoria(\Illuminate\Http\Request $request)
    {
        $valores = array_filter(explode("\n", str_replace("\r", "", $request->valores)));
        $data = [
            'mision' => $request->mision,
            'vision' => $request->vision,
            'valores' => $valores
        ];
        Storage::put('json/quienes.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        return back()->with('success', 'Información actualizada correctamente');
    }
}

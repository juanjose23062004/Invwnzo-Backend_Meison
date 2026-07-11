<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Traits\Auditable;

class CategoriaController extends Controller
{

    use Auditable;

    public function index()
    {
        return response()->json(
            Categoria::with('productos')
                ->where('empresa_id', auth()->user()->empresa_id)
                ->latest()
                ->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => [
                'required',
                Rule::unique('categorias')->where(
                    fn($q) =>
                    $q->where('empresa_id', auth()->user()->empresa_id)
                )
            ],
            'descripcion' => 'nullable'
        ]);

        $categoria = Categoria::create([
            'empresa_id' => auth()->user()->empresa_id,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'activa' => true
        ]);

        $this->registrarAuditoria('CREÓ CATEGORÍA', 'CATEGORIAS');

        return response()->json([
            'message' => 'Categoría creada',
            'categoria' => $categoria
        ]);
    }

    public function update(Request $request, $id)
    {
        $categoria = Categoria::where('empresa_id', auth()->user()->empresa_id)
            ->findOrFail($id);

        $request->validate([
            'nombre' => [
                'nullable',
                Rule::unique('categorias')
                    ->ignore($categoria->id)
                    ->where(
                        fn($q) =>
                        $q->where('empresa_id', auth()->user()->empresa_id)
                    )
            ],
            'descripcion' => 'nullable',
            'activa' => 'nullable|boolean'
        ]);

        $estadoNuevo = $request->has('activa')
            ? filter_var($request->activa, FILTER_VALIDATE_BOOLEAN)
            : $categoria->activa;

        $categoria->update([
            'nombre' => $request->nombre ?? $categoria->nombre,
            'descripcion' => $request->descripcion ?? $categoria->descripcion,
            'activa' => $estadoNuevo
        ]);

        if ($request->has('activa')) {
            $this->registrarAuditoria(
                $estadoNuevo ? 'ACTIVÓ CATEGORÍA' : 'DESACTIVÓ CATEGORÍA',
                'CATEGORIAS'
            );
        } else {
            $this->registrarAuditoria('EDITÓ CATEGORÍA', 'CATEGORIAS');
        }

        // SI SE DESACTIVA LA CATEGORÍA - DESACTIVA PRODUCTOS
        if ($request->has('activa') && filter_var($request->activa, FILTER_VALIDATE_BOOLEAN) === false) {
            $categoria->productos()->update([
                'activo' => false
            ]);
        }

        return response()->json([
            'message' => 'Categoría actualizada',
            'categoria' => $categoria
        ]);
    }

    public function destroy($id)
    {
        $categoria = Categoria::where('empresa_id', auth()->user()->empresa_id)
            ->findOrFail($id);

        // Desactivar productos antes de borrar
        $categoria->productos()->update([
            'activo' => false
        ]);

        $this->registrarAuditoria('ELIMINÓ CATEGORÍA', 'CATEGORIAS');

        $categoria->delete();

        return response()->json([
            'message' => 'Categoría eliminada'
        ]);
    }

    public function show($id)
    {
        $categoria = Categoria::where('empresa_id', auth()->user()->empresa_id)
            ->find($id);

        if (!$categoria) {
            return response()->json([
                'message' => 'Categoría no encontrada'
            ], 404);
        }

        return response()->json($categoria);
    }
}

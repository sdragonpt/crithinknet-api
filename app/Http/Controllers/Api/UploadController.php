<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Endpoint único e simples para imagens de capa (publicações e eventos):
// o frontend envia o ficheiro aqui primeiro (multipart/form-data), recebe
// de volta o URL público, e só depois inclui esse URL no "cover_path" do
// pedido normal (JSON) de criar/atualizar a publicação/evento. Mantém os
// Store/UpdateRequest simples (só texto) e isola a parte de ficheiros aqui.
class UploadController extends Controller
{
    // POST /api/uploads/image — só admins (ver routes/api.php, grupo 'admin')
    public function image(Request $request)
    {
        $request->validate([
            'file' => ['required', 'image', 'max:5120'], // até 5MB
        ]);

        // Guarda em storage/app/public/covers — precisa do link simbólico
        // "php artisan storage:link" para ficar acessível via /storage/...
        $path = $request->file('file')->store('covers', 'public');

        return response()->json([
            'data' => [
                'path' => $path,
                'url' => url(Storage::url($path)),
            ],
        ], 201);
    }
}

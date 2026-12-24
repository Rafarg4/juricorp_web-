<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\ContactMessage;
use App\Models\Content;
use App\Models\Post;
use App\Models\Subscriber;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Áreas de práctica', 'icon' => 'layers', 'color' => '', 'value' => Area::query()->active()->count()],
                ['label' => 'Entradas del blog', 'icon' => 'file-text', 'color' => 'green', 'value' => Post::query()->published()->count()],
                ['label' => 'Mensajes sin leer', 'icon' => 'inbox', 'color' => 'rose', 'value' => ContactMessage::query()->unread()->count()],
                ['label' => 'Suscriptores', 'icon' => 'mail', 'color' => 'amber', 'value' => Subscriber::query()->count()],
            ],
            'recent' => Content::query()->latest('updated_at')->limit(6)->get(),
            'messages' => ContactMessage::query()->latest()->limit(5)->get(),
        ]);
    }
}

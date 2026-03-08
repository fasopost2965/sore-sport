<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/client-portal', function () {
    return view('client-portal');
})->middleware(['auth', 'verified'])->name('client.portal');

use App\Models\Task;
use App\Http\Controllers\TaskController;

Route::get('/dashboard', function () {
    if (Task::count() === 0) {
        $initials = [
            ['title'=>"Négocier clause libératoire Girard",'column_id'=>'backlog','tag'=>"Transfert",'tag_color'=>"#e8f2fb",'tag_text'=>"#0a6fc2",'due'=>"15/04",'priority'=>"high",'assignees'=>["ML","KM"]],
            ['title'=>"Renouvellement contrat sponsor Nike",'column_id'=>'backlog','tag'=>"Partenariat",'tag_color'=>"#fff4e6",'tag_text'=>"#e07c00",'due'=>"20/04",'priority'=>"medium",'assignees'=>["SM"]],
            ['title'=>"Préparer rapport Q1 performances Karim",'column_id'=>'todo','tag'=>"Rapport",'tag_color'=>"#f0fdf4",'tag_text'=>"#16a34a",'due'=>"10/03",'priority'=>"high",'assignees'=>["ML"]],
            ['title'=>"Envoyer devis SSM-2026-005 à SportX",'column_id'=>'todo','tag'=>"Facturation",'tag_color'=>"#faf5ff",'tag_text'=>"#8b5cf6",'due'=>"08/03",'priority'=>"urgent",'assignees'=>["SM","ML"]],
            ['title'=>"RDV médical Thomas Girard — Clinique",'column_id'=>'todo','tag'=>"Transfert",'tag_color'=>"#e8f2fb",'tag_text'=>"#0a6fc2",'due'=>"14/03",'priority'=>"medium",'assignees'=>["ML"]],
            ['title'=>"Négociation contrat Lyon FC — Phase 2",'column_id'=>'inprogress','tag'=>"Contrat",'tag_color'=>"#fef2f2",'tag_text'=>"#ef4444",'due'=>"12/03",'priority'=>"urgent",'assignees'=>["ML","SM"]],
            ['title'=>"Contrat avenant n°2 — Vérification juridique",'column_id'=>'review','tag'=>"Juridique",'tag_color'=>"#faf5ff",'tag_text'=>"#8b5cf6",'due'=>"11/03",'priority'=>"high",'assignees'=>["ML"]],
            ['title'=>"Signature contrat saison 2024-25 Karim",'column_id'=>'done','tag'=>"Contrat",'tag_color'=>"#f0fdf4",'tag_text'=>"#16a34a",'due'=>"01/09/24",'priority'=>"done",'assignees'=>["ML","KM"]],
        ];
        foreach($initials as $t) { Task::create($t); }
    }
    $tasks = Task::all();
    return view('dashboard.index', compact('tasks'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
});

Route::get('/dashboard-v2', function () {
    return view('dashboard-v2');
});

Route::get('/invoice-preview', function (\Illuminate\Http\Request $request) {
    $id = $request->query('id', 'Brouillon');
    return view('invoice-preview', ['id' => $id]);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

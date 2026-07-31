<?php

use App\Http\Controllers\Admin\AdminSessionController;
use App\Http\Controllers\Admin\BotController;
use App\Http\Controllers\Admin\CafeteriaController;
use App\Http\Controllers\Admin\ConvenioBannerController;
use App\Http\Controllers\Admin\ConvenioController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\HomeAboutController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\ProfessionalController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SpecialtyAreaController;
use App\Http\Controllers\Admin\SpecialtyTopicController;
use App\Http\Controllers\Admin\SpecialtyYoutubeVideoController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\VentaController;
use App\Http\Controllers\ProfileController;
use App\Models\Page;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('session/keep-alive', [AdminSessionController::class, 'keepAlive'])->name('session.keep-alive');
    Route::post('session/close', [AdminSessionController::class, 'close'])->name('session.close');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('inicio')->name('inicio.')->group(function () {
        Route::get('/portada', [HeroSlideController::class, 'index'])->name('portada');
        Route::get('/menu', [MenuItemController::class, 'index'])->name('menu');
        Route::get('/nosotros', [HomeAboutController::class, 'edit'])->name('nosotros.edit');
        Route::put('/nosotros', [HomeAboutController::class, 'update'])->name('nosotros.update');
        Route::get('/secciones', function () {
            $page = Page::query()->where('slug', 'index')->firstOrFail();

            return redirect()->route('admin.paginas.edit', $page);
        })->name('secciones');
    });

    Route::get('/configuracion', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/configuracion', [SettingsController::class, 'update'])->name('settings.update');

    Route::post('bot/ask', [BotController::class, 'ask'])->name('bot.ask');
    Route::resource('bot', BotController::class)->except(['show']);

    Route::post('menu/reorder', [MenuItemController::class, 'reorder'])->name('menu.reorder');
    Route::patch('menu/{menuItem}/visibility', [MenuItemController::class, 'toggleVisibility'])->name('menu.visibility');
    Route::resource('menu', MenuItemController::class)->parameters(['menu' => 'menuItem']);
    Route::resource('paginas', PageController::class)->parameters(['paginas' => 'page']);
    Route::resource('banners-inicio', HeroSlideController::class)->parameters(['banners-inicio' => 'heroSlide']);

    Route::get('especialidades', [SpecialtyAreaController::class, 'index'])->name('especialidades.index');
    Route::get('especialidades/{especialidade}/edit', [SpecialtyAreaController::class, 'edit'])->name('especialidades.edit');
    Route::put('especialidades/{especialidade}', [SpecialtyAreaController::class, 'update'])->name('especialidades.update');
    Route::get('especialidades/{especialidade}/temas/create', [SpecialtyTopicController::class, 'create'])->name('especialidades.temas.create');
    Route::post('especialidades/{especialidade}/temas', [SpecialtyTopicController::class, 'store'])->name('especialidades.temas.store');
    Route::get('especialidades/temas/{tema}/edit', [SpecialtyTopicController::class, 'edit'])->name('especialidades.temas.edit');
    Route::put('especialidades/temas/{tema}', [SpecialtyTopicController::class, 'update'])->name('especialidades.temas.update');
    Route::delete('especialidades/temas/{tema}', [SpecialtyTopicController::class, 'destroy'])->name('especialidades.temas.destroy');

    Route::resource('youtube-videos', SpecialtyYoutubeVideoController::class)->except(['show']);

    Route::get('cafeteria', [CafeteriaController::class, 'edit'])->name('cafeteria.edit');
    Route::put('cafeteria', [CafeteriaController::class, 'update'])->name('cafeteria.update');
    Route::post('cafeteria/galeria', [CafeteriaController::class, 'storeGallery'])->name('cafeteria.gallery.store');
    Route::delete('cafeteria/galeria/{galleryItem}', [CafeteriaController::class, 'destroyGallery'])->name('cafeteria.gallery.destroy');

    Route::resource('profesionales', ProfessionalController::class)->parameters(['profesionales' => 'professional']);
    Route::resource('testimonios', TestimonialController::class);
    Route::resource('convenios', ConvenioController::class);
    Route::resource('banners-convenios', ConvenioBannerController::class)->parameters(['banners-convenios' => 'convenioBanner']);
    Route::resource('planes', PlanController::class);
    Route::get('ventas', [VentaController::class, 'index'])->name('ventas.index');
    Route::get('ventas/{venta}', [VentaController::class, 'show'])->name('ventas.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

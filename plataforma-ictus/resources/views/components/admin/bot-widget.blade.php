@php
    use App\Models\Bot;
    use Illuminate\Support\Facades\Schema;

    $botSuggestions = collect();
    if (Schema::hasTable('bot')) {
        $botSuggestions = Bot::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(6)
            ->pluck('question');
    }
@endphp

<div
    class="admin-bot-widget"
    data-admin-bot
    data-admin-bot-ask-url="{{ route('admin.bot.ask') }}"
    data-admin-bot-suggestions='@json($botSuggestions)'
>
    <div class="admin-bot-panel" hidden aria-hidden="true">
        <header class="admin-bot-panel-head">
            <div class="admin-bot-panel-title">
                <x-admin.bot-avatar size="md" class="admin-bot-panel-avatar" />
                <div>
                    <strong>Asistente Ichtus</strong>
                    <span>Guías del panel</span>
                </div>
            </div>
            <button type="button" class="admin-bot-close" aria-label="Cerrar asistente"><i class="bi bi-x-lg"></i></button>
        </header>

        <div class="admin-bot-messages" data-admin-bot-messages>
            <div class="admin-bot-msg admin-bot-msg--bot">
                <x-admin.bot-avatar size="sm" data-admin-bot-avatar-clone />
                <div class="admin-bot-bubble">
                    <p>¡Hola! Soy tu ayudante con delantal. Pregúntame cómo usar la plataforma o elige una sugerencia.</p>
                </div>
            </div>
        </div>

        <div class="admin-bot-suggestions" data-admin-bot-suggestions></div>

        <form class="admin-bot-form" data-admin-bot-form>
            <input type="text" class="admin-bot-input" name="q" placeholder="Ej: ¿Cómo agrego profesionales?" autocomplete="off" maxlength="255" required>
            <button type="submit" class="admin-bot-send" aria-label="Enviar pregunta"><i class="bi bi-send-fill"></i></button>
        </form>
    </div>

    <button type="button" class="admin-bot-launcher" aria-label="Abrir asistente de ayuda" aria-expanded="false">
        <div class="admin-bot-launcher-stack">
            <div class="admin-bot-launcher-bubble">
                <span>¿Necesitas ayuda?</span>
            </div>
            <x-admin.bot-avatar size="lg" class="admin-bot-launcher-avatar" />
        </div>
    </button>
</div>

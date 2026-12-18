<nav class="sm:hidden fixed bottom-0 inset-x-0 z-40 bg-sv-fondo/95 backdrop-blur border-t border-sv-filete px-4 pt-2 pb-[calc(0.5rem+env(safe-area-inset-bottom))]" aria-label="Acciones rápidas">
    <a href="{{ \App\Support\WhatsApp::link() }}" target="_blank" rel="noopener"
       class="w-full min-h-[48px] inline-flex items-center justify-center gap-2.5 rounded-boton bg-[#25D366] px-6 py-3 font-semibold text-sv-navy-900 hover:opacity-90 transition">
        @include('firm.icons.whatsapp', ['class' => 'w-5 h-5'])
        <span>Escríbanos por WhatsApp</span>
    </a>
</nav>

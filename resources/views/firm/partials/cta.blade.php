<!-- Llamado final -->
<section class="bg-sv-oro text-sv-navy-900 py-16 md:py-20">
    <div class="mx-auto max-w-6xl px-6 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <h2 class="display-md text-sv-navy-800">
            ¿Su empresa ya cumple la <em class="italic">LOPDP</em>?
        </h2>
        <a href="{{ \App\Support\WhatsApp::link('protección de datos (LOPDP)') }}" target="_blank" rel="noopener"
           class="shrink-0 inline-flex items-center justify-center gap-2.5 rounded-boton bg-[#25D366] px-8 py-4 font-semibold text-sv-navy-900 hover:opacity-90 transition">
            @include('firm.icons.whatsapp', ['class' => 'w-5 h-5'])
            <span>Consultar por WhatsApp</span>
        </a>
    </div>
</section>

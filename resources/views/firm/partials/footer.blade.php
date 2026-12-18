<!-- Footer -->
<footer class="bg-sv-navy-logo border-t border-white/10 py-14 text-white">
    <div class="mx-auto max-w-6xl px-6 flex flex-col md:flex-row items-center justify-between gap-8 text-sm text-white/75">
        <a href="{{ route('home') }}#inicio" class="inline-block focus-visible:ring-2 ring-sv-bronce ring-offset-2 rounded-tarjeta">
            <img src="/branding/sv-logo-oficial.png" alt="Santamaría Velasco &amp; Asociados" width="236" height="192" class="h-28 w-auto" />
        </a>
        <div class="text-center md:text-right space-y-1">
            <p class="font-serif text-xl text-white">Santamaría Velasco &amp; Asociados</p>
            <p>&copy; {{ substr($firm['updated_at'], 0, 4) }} · {{ $firm['contact']['city'] }} · {{ $firm['contact']['coverage'] }}</p>
        </div>
    </div>
</footer>

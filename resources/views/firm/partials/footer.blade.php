<!-- Footer -->
<footer class="bg-sv-navy-900 border-t border-white/10 py-10">
    <div class="mx-auto max-w-6xl px-6 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-white/60">
        <p class="font-serif text-white">Santamaría Velasco <span class="text-sv-bronce">&amp; Asociados</span></p>
        <p>&copy; {{ substr($firm['updated_at'], 0, 4) }} · {{ $firm['contact']['city'] }} · {{ $firm['contact']['coverage'] }}</p>
    </div>
</footer>

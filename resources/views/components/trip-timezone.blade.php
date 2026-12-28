<span class="mt-1 block text-sm font-normal text-data">
    {{ config('app.timezone') === 'America/Sao_Paulo' ? 'Horário de Brasília (UTC-3)' : 'UTC' . now()->format('P') }}
</span>

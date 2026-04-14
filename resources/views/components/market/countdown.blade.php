@props(['to'])

<div
    x-data="{
        to: new Date('{{ \Illuminate\Support\Carbon::parse($to)->toIso8601String() }}').getTime(),
        now: Date.now(),
        tick() { this.now = Date.now() },
        get left() { return Math.max(0, this.to - this.now) },
        get hh() { return String(Math.floor(this.left / 1000 / 60 / 60)).padStart(2, '0') },
        get mm() { return String(Math.floor((this.left / 1000 / 60) % 60)).padStart(2, '0') },
        get ss() { return String(Math.floor((this.left / 1000) % 60)).padStart(2, '0') },
    }"
    x-init="tick(); setInterval(() => tick(), 1000)"
    class="inline-flex items-center gap-1 rounded-xl bg-gray-900 px-2 py-1 text-xs font-bold text-white"
>
    <span x-text="hh"></span><span>:</span><span x-text="mm"></span><span>:</span><span x-text="ss"></span>
</div>


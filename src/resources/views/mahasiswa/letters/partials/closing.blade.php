{{-- Keterangan tambahan dan pernyataan di akhir formulir. Butuh: $notes, $named --}}
<div>
  <label for="notes" class="text-body font-semibold">Keterangan tambahan (opsional)</label>
  <textarea id="notes" @if($named) name="notes" @endif rows="2" maxlength="2000" placeholder="Catatan pendukung untuk verifikator BAAK"
    class="mt-1.5 block min-h-[68px] w-full rounded-control border border-baak-field bg-white px-3 py-3 text-base/5 sm:text-body font-medium placeholder:font-normal placeholder:text-baak-placeholder">{{ $notes }}</textarea>
</div>
<label class="flex cursor-pointer items-center gap-2.5 py-1 text-body font-medium">
  <span class="relative grid size-5 shrink-0 place-items-center">
    <input type="checkbox" required class="peer absolute inset-0 size-5 cursor-pointer appearance-none rounded border border-baak-field bg-white checked:border-baak-green checked:bg-baak-green" />
    <x-baak.icon name="check-white-14" class="pointer-events-none relative hidden peer-checked:block" />
  </span>
  Saya telah memeriksa data dan menyatakan informasi di atas benar
</label>
<div class="h-px bg-baak-line"></div>

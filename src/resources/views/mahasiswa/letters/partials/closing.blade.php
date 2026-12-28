{{-- Keterangan tambahan dan pernyataan di akhir formulir. Butuh: $notes, $named --}}
<div>
  <label for="notes" class="text-[12px]/[17px] font-semibold">Keterangan tambahan (opsional)</label>
  <textarea id="notes" @if($named) name="notes" @endif rows="2" maxlength="2000" placeholder="Catatan pendukung untuk verifikator BAAK"
    class="mt-[5px] block min-h-[58px] w-full rounded-[18px] border border-[#d5e6df] bg-white px-[11px] py-[9px] text-[13px]/[18px] font-medium placeholder:font-normal placeholder:text-[#6f867f]">{{ $notes }}</textarea>
</div>
<label class="flex cursor-pointer items-center gap-2 text-[12px]/[17px] font-medium">
  <span class="relative grid size-5 shrink-0 place-items-center">
    <input type="checkbox" required class="peer absolute inset-0 size-5 cursor-pointer appearance-none rounded-full border border-[#6f867f] bg-white checked:border-baak-green checked:bg-baak-green" />
    <x-baak.icon name="check-white-14" class="pointer-events-none relative hidden peer-checked:block" />
  </span>
  Saya telah memeriksa data dan menyatakan informasi di atas benar
</label>
<div class="h-px bg-baak-line"></div>

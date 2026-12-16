@if ($errors->any())
    <div class="mb-6 rounded-xs border border-[#9f1239]/30 bg-[#ffe4e6] px-4 py-3 text-sm text-[#9f1239]" role="alert">
        <p class="font-semibold">Periksa kembali isian formulir berikut:</p>
        <ul class="mt-1 list-disc space-y-0.5 pl-5 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

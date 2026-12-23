@props(['surat'])

<span @class([
    'text-[#15803D]' => $surat->isApproved(),
    'text-amber-800' => $surat->isPending(),
    'text-[#B91C1C]' => $surat->isRejected(),
    'text-[#52525B]' => $surat->isDraft(),
])>{{ $surat->statusLabel() }}</span>

@props(['id','first'=>false])
@php
$wide=$id==9355;
$max=$wide?2048:1365;
$alt=[9364=>'Dr. Breno de jaleco à mesa do consultório',9355=>'Dr. Breno usando o microscópio odontológico',9373=>'Consultório do Dr. Breno na Clínica Value',9540=>'Dr. Breno sentado junto à janela'];
@endphp
<img src="/images/{{ $id }}-880.webp" srcset="/images/{{ $id }}-480.webp 480w, /images/{{ $id }}-880.webp 880w, /images/{{ $id }}-{{ $max }}.webp {{ $max }}w" sizes="{{ $wide?($attributes->has('compact')?'(max-width: 700px) 88vw, 42vw':'(max-width: 920px) 145vh, 100vw'):($first?'(max-width: 700px) 100vw, 60vw':'(max-width: 700px) 100vw, 44vw') }}" width="{{ $max }}" height="{{ $wide?1365:2048 }}" alt="{{ $alt[$id] }}" loading="{{ $first?'eager':'lazy' }}" fetchpriority="{{ $first?'high':'auto' }}">

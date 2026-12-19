@props(['demo','label'=>'Falar pelo WhatsApp','today'=>false])
@php
$phone=config('clinic.phone');
$message=array_values(config('clinic.messages'))[(int)$today];
@endphp
<a {{ $attributes->class('cta') }} @if(!$demo) href="https://wa.me/{{ ltrim($phone,'+') }}?text={{ rawurlencode($message) }}" @else href="#demo" data-demo="{{ (int)$today }}" @endif>
<svg aria-hidden="true" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3.6 17.3a10 10 0 1 1 3.3 3.3L2 22z"/><path fill="currentColor" stroke="none" d="M7 7q1-1 2-.5l1.3 3-1 1.4q1.1 2.4 3.9 3.7l1.4-1.7 3 1.5q.3 3.7-3.6 3Q6 14 6.3 8.8Z"/></svg>{{ $demo ? ($today ? 'Simular consulta de horário' : 'Simular WhatsApp') : $label }}</a>

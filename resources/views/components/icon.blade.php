@props(['name', 'class' => 'h-5 w-5'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('user')
            <path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="8" r="4"/>
            @break
        @case('chat')
            <path d="M21 11.5a8.5 8.5 0 0 1-12.8 7.3L3 20l1.2-4.1A8.5 8.5 0 1 1 21 11.5Z"/>
            @break
        @case('bell')
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/>
            @break
        @case('utensils')
            <path d="M3 2v7a4 4 0 0 0 4 4h1"/><path d="M7 2v20"/><path d="M11 2v6a4 4 0 0 1-4 4"/><path d="M17 2v20"/><path d="M17 2c3 2 4 5 4 9h-4"/>
            @break
        @case('theater')
            <path d="M2 5h12v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5Z"/><path d="M14 8h8v7a5 5 0 0 1-5 5h-1"/><path d="M6 10h.01M10 10h.01M6 15c1.3 1 2.7 1 4 0M17 12h.01M20 12h.01"/>
            @break
        @case('alert')
            <path d="M10.3 3.9 2.6 17.2A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4m0 4h.01"/>
            @break
        @case('gem')
            <path d="M6 3h12l4 6-10 12L2 9l4-6Z"/><path d="M2 9h20M6 3l3 6 3 12 3-12 3-6"/>
            @break
        @case('file')
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8m-8 4h8"/>
            @break
        @case('bed')
            <path d="M2 4v16m20-6v6M2 14h20v-3a3 3 0 0 0-3-3H9v6"/><path d="M2 10h7"/>
            @break
        @case('clock')
            <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
            @break
        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>
            @break
        @case('car')
            <path d="m5 17-1 3m15-3 1 3M5 17h14l2-7H3l2 7Z"/><path d="m6 10 2-5h8l2 5M5 14h.01M19 14h.01"/>
            @break
        @case('waves')
            <path d="M2 6c2.5 0 2.5 2 5 2s2.5-2 5-2 2.5 2 5 2 2.5-2 5-2M2 12c2.5 0 2.5 2 5 2s2.5-2 5-2 2.5 2 5 2 2.5-2 5-2M2 18c2.5 0 2.5 2 5 2s2.5-2 5-2 2.5 2 5 2 2.5-2 5-2"/>
            @break
        @case('spa')
            <path d="M12 22c4-3 7-7 7-12a7 7 0 0 0-14 0c0 5 3 9 7 12Z"/><path d="M12 22V10m-5 1 5 4 5-4"/>
            @break
        @case('leaf')
            <path d="M20 4c-9 0-15 4-15 11a5 5 0 0 0 5 5c7 0 11-7 10-16Z"/><path d="M4 21c3-5 7-8 12-11"/>
            @break
        @case('phone')
            <path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 3.1 5.2 2 2 0 0 1 5.1 3h3a2 2 0 0 1 2 1.7l.5 2.8a2 2 0 0 1-.6 1.7L8.1 11a16 16 0 0 0 4.9 4.9l1.8-1.9a2 2 0 0 1 1.7-.6l2.8.5a2 2 0 0 1 1.7 2Z"/>
            @break
        @case('broom')
            <path d="m3 21 9-9m-6 2 4 4M14 4l6 6-6 6-6-6 6-6Z"/><path d="m17 1 6 6"/>
            @break
        @case('key')
            <circle cx="8" cy="15" r="5"/><path d="m11.5 11.5 9-9L23 5l-3 3 2 2-3 3-2-2-2 2"/>
            @break
        @case('building')
            <path d="M3 21h18M5 21V5l7-3 7 3v16M9 9h.01M15 9h.01M9 13h.01M15 13h.01M10 21v-4h4v4"/>
            @break
        @case('crown')
            <path d="m2 8 5 4 5-8 5 8 5-4-2 12H4L2 8Z"/><path d="M4 20h16"/>
            @break
        @case('mic')
            <rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10v2a7 7 0 0 0 14 0v-2m-7 9v3m-4 0h8"/>
            @break
        @case('copy')
            <rect x="8" y="8" width="13" height="13" rx="2"/><path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"/>
            @break
        @case('ticket')
            <path d="M2 9a3 3 0 0 0 0 6v4h20v-4a3 3 0 0 1 0-6V5H2v4Z"/><path d="M13 5v2m0 4v2m0 4v1"/>
            @break
        @case('plus')
            <path d="M12 5v14m-7-7h14"/>
            @break
        @case('search')
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            @break
        @case('trash')
            <path d="M3 6h18m-2 0-1 14H6L5 6m4 0V4h6v2m-5 4v6m4-6v6"/>
            @break
        @case('book')
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
            @break
        @case('volume')
            <path d="M11 5 6 9H3v6h3l5 4V5Zm4 4a5 5 0 0 1 0 6m3-9a9 9 0 0 1 0 12"/>
            @break
        @case('edit')
            <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
            @break
        @case('check')
            <path d="m5 12 4 4L19 6"/>
            @break
        @case('close')
            <path d="m18 6-12 12M6 6l12 12"/>
            @break
        @case('arrow-right')
            <path d="M5 12h14m-7-7 7 7-7 7"/>
            @break
        @case('wifi')
            <path d="M5 12.55a11 11 0 0 1 14.08 0M1.42 9a16 16 0 0 1 21.16 0M8.53 16.11a6 6 0 0 1 6.95 0M12 20h.01"/>
            @break
        @case('sparkles')
            <path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Zm7 12 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z"/>
            @break
    @endswitch
</svg>

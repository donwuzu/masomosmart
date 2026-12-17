@php($countryCode = strtoupper($countryCode ?? ''))

<span class="country-flag" data-country-code="{{ $countryCode }}" aria-hidden="true">
    @switch($countryCode)
        @case('US')
            <svg viewBox="0 0 30 20" focusable="false">
                <rect width="30" height="20" fill="#fff" />
                <path fill="#b22234" d="M0 0h30v1.54H0zM0 3.08h30v1.54H0zM0 6.15h30v1.54H0zM0 9.23h30v1.54H0zM0 12.31h30v1.54H0zM0 15.38h30v1.54H0zM0 18.46h30V20H0z" />
                <rect width="12.3" height="10.77" fill="#3c3b6e" />
                <g fill="#fff">
                    <circle cx="1.5" cy="1.2" r=".35" /><circle cx="4" cy="1.2" r=".35" /><circle cx="6.5" cy="1.2" r=".35" /><circle cx="9" cy="1.2" r=".35" /><circle cx="11.5" cy="1.2" r=".35" />
                    <circle cx="2.8" cy="2.5" r=".35" /><circle cx="5.3" cy="2.5" r=".35" /><circle cx="7.8" cy="2.5" r=".35" /><circle cx="10.3" cy="2.5" r=".35" />
                    <circle cx="1.5" cy="3.8" r=".35" /><circle cx="4" cy="3.8" r=".35" /><circle cx="6.5" cy="3.8" r=".35" /><circle cx="9" cy="3.8" r=".35" /><circle cx="11.5" cy="3.8" r=".35" />
                    <circle cx="2.8" cy="5.1" r=".35" /><circle cx="5.3" cy="5.1" r=".35" /><circle cx="7.8" cy="5.1" r=".35" /><circle cx="10.3" cy="5.1" r=".35" />
                    <circle cx="1.5" cy="6.4" r=".35" /><circle cx="4" cy="6.4" r=".35" /><circle cx="6.5" cy="6.4" r=".35" /><circle cx="9" cy="6.4" r=".35" /><circle cx="11.5" cy="6.4" r=".35" />
                    <circle cx="2.8" cy="7.7" r=".35" /><circle cx="5.3" cy="7.7" r=".35" /><circle cx="7.8" cy="7.7" r=".35" /><circle cx="10.3" cy="7.7" r=".35" />
                    <circle cx="1.5" cy="9" r=".35" /><circle cx="4" cy="9" r=".35" /><circle cx="6.5" cy="9" r=".35" /><circle cx="9" cy="9" r=".35" /><circle cx="11.5" cy="9" r=".35" />
                </g>
            </svg>
            @break
        @case('GB')
            <svg viewBox="0 0 30 20" focusable="false">
                <rect width="30" height="20" fill="#012169" />
                <path d="M0 0 30 17M30 0 0 17" stroke="#fff" stroke-width="4.8" />
                <path d="M0 0 30 17M30 0 0 17" stroke="#c8102e" stroke-width="1.9" />
                <path d="M15 0v20M0 10h30" stroke="#fff" stroke-width="7" />
                <path d="M15 0v20M0 10h30" stroke="#c8102e" stroke-width="3.8" />
            </svg>
            @break
        @case('AU')
            <svg viewBox="0 0 30 20" focusable="false">
                <rect width="30" height="20" fill="#00008b" />
                <svg x="0" y="0" width="14" height="9.33" viewBox="0 0 30 20">
                    <rect width="30" height="20" fill="#012169" />
                    <path d="M0 0 30 17M30 0 0 17" stroke="#fff" stroke-width="4.8" />
                    <path d="M0 0 30 17M30 0 0 17" stroke="#c8102e" stroke-width="1.9" />
                    <path d="M15 0v20M0 10h30" stroke="#fff" stroke-width="7" />
                    <path d="M15 0v20M0 10h30" stroke="#c8102e" stroke-width="3.8" />
                </svg>
                <path fill="#fff" d="m22 3 .65 1.35 1.5.22-1.08 1.05.25 1.49L22 6.4l-1.32.71.25-1.49-1.08-1.05 1.5-.22L22 3Zm-5 5 .48 1 .99.14-.72.7.17.99-.92-.47-.92.47.17-.99-.72-.7.99-.14.48-1Zm9 1 .48 1 .99.14-.72.7.17.99-.92-.47-.92.47.17-.99-.72-.7.99-.14.48-1Zm-6 4 .48 1 .99.14-.72.7.17.99-.92-.47-.92.47.17-.99-.72-.7.99-.14.48-1Zm7 3 .48 1 .99.14-.72.7.17.99-.92-.47-.92.47.17-.99-.72-.7.99-.14.48-1Z" />
                <path fill="#fff" d="m15 13 .8 1.7 1.9.28-1.37 1.34.32 1.89-1.65-.89-1.65.89.32-1.89-1.37-1.34 1.9-.28L15 13Z" />
            </svg>
            @break
        @case('QA')
            <svg viewBox="0 0 30 20" focusable="false">
                <rect width="30" height="20" fill="#8a1538" />
                <path fill="#fff" d="M0 0h10l-1.7 1.11L10 2.22 8.3 3.33 10 4.44 8.3 5.56 10 6.67 8.3 7.78 10 8.89 8.3 10 10 11.11 8.3 12.22 10 13.33 8.3 14.44 10 15.56 8.3 16.67 10 17.78 8.3 18.89 10 20H0z" />
            </svg>
            @break
    @endswitch
</span>

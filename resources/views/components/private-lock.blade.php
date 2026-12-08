@if ($user->private_account)
    <svg class="w-3.5 h-3.5 inline-block shrink-0 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-label="Protected account" role="img">
        <title>Protected account</title>
        <circle cx="12" cy="16" r="1"/>
        <rect x="3" y="10" width="18" height="12" rx="2"/>
        <path d="M7 10V7a5 5 0 0 1 10 0v3"/>
    </svg>
@endif
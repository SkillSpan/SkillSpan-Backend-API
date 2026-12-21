@if (\App\Support\PanelAccess::isAdministrator(auth()->user()))
  <a class="nav-item" href="{{ route('l5-swagger.default.api') }}">
    <span class="ic">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3.5H5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-13a2 2 0 0 0-2-2h-2M7 3.5V2h10v1.5M7 3.5h10M7 9h10M7 13h10M7 17h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </span>
    API Documentation
  </a>
@endif

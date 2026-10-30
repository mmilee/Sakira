{{-- Include once near the end of your main Blade layout, before </body>. --}}
<div id="sakira-top-progress" class="sakira-top-progress" aria-hidden="true"><span></span></div>
<div id="sakira-pull-indicator" class="sakira-pull-indicator" role="status" aria-live="polite">
    <span class="sakira-pull-icon" aria-hidden="true">↻</span>
    <span class="sakira-pull-text">Tarik ke bawah untuk menyegarkan data</span>
</div>
<div id="sakira-toast-region" class="sakira-toast-region" aria-live="polite" aria-atomic="false"></div>
<link rel="stylesheet" href="{{ asset('css/sakira-interactions.css') }}">
<script src="{{ asset('js/sakira-interactions.js') }}" defer></script>

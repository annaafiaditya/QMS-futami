@if(session('success'))
    <div class="max-w-7xl mx-auto mt-4 px-4 sm:px-6 lg:px-8">
        <div role="status" aria-live="polite" class="js-flash bg-[var(--theme-pale)] border border-[rgba(74,139,223,0.12)] text-[var(--theme-dark)] p-3 rounded shadow-sm">
            {{ session('success') }}
        </div>
    </div>
@endif
@if(session('error'))
    <div class="max-w-7xl mx-auto mt-4 px-4 sm:px-6 lg:px-8">
        <div role="alert" class="js-flash bg-[linear-gradient(90deg,#EFFAFD,rgba(160,0,109,0.03))] border border-[rgba(160,0,109,0.08)] text-[var(--theme-purple)] p-3 rounded shadow-sm">
            {{ session('error') }}
        </div>
    </div>
@endif

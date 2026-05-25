<div class="-mx-1 mb-6 flex gap-3 overflow-x-auto px-1 pb-2 whitespace-nowrap">
  <a href="{{ route('admin.journeys.dashboard') }}"
    class="shrink-0 rounded-lg px-4 py-2 text-sm font-semibold {{ request()->routeIs('admin.journeys.dashboard') ? 'bg-slate-900 text-white' : 'border border-slate-300 text-slate-700 hover:bg-slate-100' }}">
    Journey Dashboard
  </a>

  <a href="{{ route('admin.journeys.stays') }}"
    class="shrink-0 rounded-lg px-4 py-2 text-sm font-semibold {{ request()->routeIs('admin.journeys.stays') ? 'bg-slate-900 text-white' : 'border border-slate-300 text-slate-700 hover:bg-slate-100' }}">
    Stay Timeline
  </a>

  <a href="{{ route('admin.journeys.analytics') }}"
    class="shrink-0 rounded-lg px-4 py-2 text-sm font-semibold {{ request()->routeIs('admin.journeys.analytics') ? 'bg-slate-900 text-white' : 'border border-slate-300 text-slate-700 hover:bg-slate-100' }}">
    Analytics
  </a>

  <a href="{{ route('admin.journeys.tiles') }}"
    class="shrink-0 rounded-lg px-4 py-2 text-sm font-semibold {{ request()->routeIs('admin.journeys.tiles') ? 'bg-slate-900 text-white' : 'border border-slate-300 text-slate-700 hover:bg-slate-100' }}">
    Tiles View
  </a>

  <a href="{{ route('admin.journeys.where-was-i') }}"
    class="shrink-0 rounded-lg px-4 py-2 text-sm font-semibold {{ request()->routeIs('admin.journeys.where-was-i') ? 'bg-slate-900 text-white' : 'border border-slate-300 text-slate-700 hover:bg-slate-100' }}">
    Where Was I?
  </a>
</div>

@php
  $post = $post ?? null;
@endphp

@if ($errors->any())
  <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">
    <ul class="list-disc list-inside space-y-1">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="space-y-6">
  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">
      Title <span class="text-rose-500">*</span>
    </label>
    <input type="text" name="title" value="{{ old('title', $post?->title) }}" placeholder="Write a clear post title"
      class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-sky-400 focus:outline-none focus:ring-4 focus:ring-sky-100">
  </div>

  <div>
    <label class="mb-2 block text-sm font-medium text-slate-700">
      Body <span class="text-rose-500">*</span>
    </label>
    <textarea name="body" rows="9" placeholder="Share your thoughts, notes, or update..."
      class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-sky-400 focus:outline-none focus:ring-4 focus:ring-sky-100">{{ old('body', $post?->body) }}</textarea>
  </div>
</div>

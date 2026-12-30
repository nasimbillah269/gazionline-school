{{-- Heading of one part of the course details page (empty = the standard heading) --}}
<input type="text" class="adm-input adm-input--sm mb-2" name="page_titles[{{ $key }}]" maxlength="150"
       value="{{ old('page_titles.' . $key, ($course->page_titles ?? [])[$key] ?? \App\Models\Course::PAGE_TITLES[$key]) }}"
       placeholder="{{ \App\Models\Course::PAGE_TITLES[$key] }}" aria-label="Section heading">

<article class="card{{ $isFeature ? ' feature' : '' }}">
  @if (!empty($course['image']))
    <img src="{{ $course['image'] }}" alt="{{ $course['alt'] }}">
  @endif
  <div class="card-body">
    <p class="card-meta"><span>{{ $course['number'] }}</span>{{ $course['title'] }}</p>
    <p>{{ $course['description'] }}</p>
    <p class="card-info">{{ $course['category']['Level'] }} &middot; {{ formatDuration($course['category']['Length']) }}</p>
    @if ($showActions)
      <p class="card-actions">
        <a href="edit.php?id={{ $course['id'] }}">Edit</a>
        <a href="delete.php?id={{ $course['id'] }}">Delete</a>
      </p>
    @endif
  </div>
</article>

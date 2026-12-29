@extends('layout')
@section('title', 'Video Editing For Dummies')

@section('content')
  <main>
    <div class="content">

      <section class="hero">
        <figure>
          <video controls poster="Assets/Image.jpg">
            <source src="Assets/Video.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <figcaption>Intro: what you will learn</figcaption>
        </figure>
        <div class="hero-text">
          <p class="eyebrow">Beginner Guide</p>
          <h1>Video Editing For Dummies</h1>
          <p>Learn how to turn raw footage into a finished video, one simple step at a time.</p>
          <a href="#topics" class="button">Start Learning</a>
        </div>
      </section>

      <section class="gallery-section" id="topics">
        <h2>Topics</h2>

        <form method="get" action="index.php#topics" class="search-form">
          <input type="search" name="q" placeholder="Search courses" aria-label="Search courses"
                 value="{{ $search }}">
          <select name="filter" aria-label="Filter by level">
            <option value="">All levels</option>
            @foreach ($levels as $level)
              <option value="{{ $level['level_id'] }}"{{ $filter === (int) $level['level_id'] ? ' selected' : '' }}>
                {{ $level['level_name'] }}
              </option>
            @endforeach
          </select>
          <button type="submit" class="button">Search</button>
          <a href="index.php#topics">Reset</a>
        </form>

        <div class="gallery">
          @forelse ($featuredCourses as $index => $course)
            @include('partials.course-card', ['course' => $course, 'isFeature' => $index === 0 && $page === 1, 'showActions' => $loggedIn])
          @empty
            <p>No courses match your search.</p>
          @endforelse
        </div>

        @if ($pageLinks)
          <nav class="pagination" aria-label="Pages">
            @foreach ($pageLinks as $number => $url)
              @if ($number === $page)
                <a href="{{ $url }}" class="current" aria-current="page">{{ $number }}</a>
              @else
                <a href="{{ $url }}">{{ $number }}</a>
              @endif
            @endforeach
          </nav>
        @endif
      </section>

      <section class="gallery-section" id="beginner">
        <h2>Beginner Courses</h2>

        <div class="gallery">
          @forelse ($beginnerCourses as $course)
            @include('partials.course-card', ['course' => $course, 'isFeature' => false, 'showActions' => false])
          @empty
            <p>No beginner courses yet.</p>
          @endforelse
        </div>
      </section>

    </div>

    <aside id="about">
      <h2>Getting Started</h2>

      <figure>
        <img src="Assets/Figure.png" alt="Full editing window of a free video editor with preview, project bin and timeline">
        <figcaption>A video editing window. Image: Kdenlive team, Wikimedia Commons (CC BY 3.0)</figcaption>
      </figure>
      <audio controls>
        <source src="Assets/Audio.mp3" type="audio/mpeg">
        Your browser does not support the audio tag.
      </audio>

      <p>Listen to a short audio guide with tips for your first edit.</p>

      <h3>Course at a Glance</h3>
      <ul class="glance-list">
        @foreach ($courseSummaries as $summary)
          <li>{{ $summary }}</li>
        @endforeach
      </ul>
      <p class="total-time">Total study time: {{ formatDuration($totalWeeks) }}</p>

      <h3>Free Software</h3>
      <ul class="tag-list">
        <li>DaVinci Resolve</li>
        <li>CapCut</li>
        <li>Shotcut</li>
        <li>Kdenlive</li>
      </ul>

      <h3>Practice Projects</h3>
      <dl class="meta-list">
        <dt>Project 1</dt>
        <dd>Edit a 30-second clip from your phone and add background music.</dd>
        <dt>Project 2</dt>
        <dd>Make a short slideshow video with text and transitions.</dd>
      </dl>
    </aside>

  </main>
@endsection

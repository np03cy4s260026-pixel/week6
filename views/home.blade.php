@extends('layout')
@section('title', 'Home')
@section('content')
<main>
    <section id="details" class="profile">
    <div class="profile-image">
        <img src="ohyul.jpg" alt="Sakira Shahi">
    </div>

    <div class="profile-info">
        <h2>About Me</h2>
        <p>
            I am Sakira Shahi. In June 2026, I became 20 years old,
            having been born on 4th June 2006. I am currently
            pursuing Cyber Security at Herald College Kathmandu.
            Previously, I studied A-levels in Computer Science,
            Mathematics and Economics.
        </p>
    </div>
    </section>
    
    <section id="learning">
      <h2>Skills:-</h2>
      <ul>
        <li>Can complete any given task diligently with some guidance.</li>
        <li>Basic programming knowledge.</li>
        <li>Can handle office environment.</li>
        <li>Basic Cyber security knowledge.</li>
        <li>Can work well under pressure</li>
      </ul>

       <article>
        <h3>You should def hire me. I will be useful to you.</h3>
        
        <p>Salary expectation is just above average.</p>
        
        
      </article>

      <figure>
        <a href="https://www.instagram.com/love.and.war/" class="My_name" target="_blank" rel="noopener">Insta:-</a>

        <img src="l0ve_and_war_qr.png" height="200" width="200" alt="Instagram QR Code">

        <figcaption> Scan to check out my profile.</figcaption>
      </figure>
    </section>

    <!-- Task 2: print every course with foreach -->
    <section id="courses">
      <h2>Featured Courses</h2>
      <form method="get" action="index.php" class="search">
        <input type="search" name="q" placeholder="Search" value="{{ $search }}">
        <select name="filter">
          <option value="">All levels</option>
          @foreach($levels as $level)
            <option value="{{ $level['level_id'] }}" {{ $filter === (string) $level['level_id'] ? 'selected' : '' }}>{{ $level['level_name'] }}</option>
          @endforeach
        </select>
        <button type="submit">Search</button>
        <a href="index.php">Reset</a>
      </form>

      @forelse($rows as $course)
        @include('partials.course-card', ['course' => $course, 'actions' => true])
      @empty
        <p>No courses match your search.</p>
      @endforelse

      <p class="pages">
        @for($i = 1; $i <= $totalPages; $i++)
          <a href="index.php?{{ http_build_query(['q' => $search, 'filter' => $filter, 'page' => $i]) }}#courses" class="{{ $i === $page ? 'current' : '' }}">{{ $i }}</a>
        @endfor
      </p>

      <h2>Beginner Courses</h2>
      @forelse($beginnerCourses as $course)
        @include('partials.course-card', ['course' => $course, 'actions' => false])
      @empty
        <p>No beginner courses yet.</p>
      @endforelse

      <h2>Course at a glance</h2>
      <ul>
        @foreach($courseSummaries as $line)
          <li>{{ $line }}</li>
        @endforeach
      </ul>

      <p>Total study time: {{ formatDuration($totalWeeks) }}</p>
    </section>

    <section id="interests" class="media-section">

    <h2>My Interests</h2>

    <p>
        Outside academics, I enjoy exploring music, creativity
        and different forms of entertainment.
    </p>

    <div class="media-container">

        <div class="media-item">
            <h3>A Little Visual Inspiration</h3>

            <video controls width="100%">
                <source src="ohyulvideo.mp4" type="video/mp4">
                Your browser does not support HTML5 video.
            </video>

            <p>A video that reflects my interests and creativity.</p>
        </div>

        <div class="media-item">
            <h3>My Favourite Music</h3>

            <audio controls>
                <source src="ohyulmusic.mp3" type="audio/mpeg">
                Your browser does not support HTML5 audio.
            </audio>

            <p>A little music to describe my mood.</p>
        </div>

    </div>

</section>
    


     <aside id="about">
      <h3>Core Skills</h3>
      <ul>
        <li>Semantic HTML & CSS</li>
        <li>JavaScript / TypeScript</li>
        <li>Python</li>
        <li>Database and SQL</li>
        <li>Server management and Data admin</li>
        <li>Computer networking</li>
        <li>Cyber security operations</li>
      </ul>

 
      <p>Currently open for part-time roles.</p>
      
    </aside>
  </main>
@endsection

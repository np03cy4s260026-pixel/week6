<article class="course">
    @if($course['image'])
        <img src="{{ imageSrc($course['image']) }}" alt="{{ $course['alt'] }}">
    @endif
    <h3>{{ $course['title'] }}</h3>
    <p>{{ $course['description'] }}</p>
    <span>{{ $course['level_name'] }}</span>
    @if($actions && $currentUser)
        <p><a href="edit.php?id={{ (int) $course['course_id'] }}">Edit</a>
           <a href="delete.php?id={{ (int) $course['course_id'] }}">Delete</a></p>
    @endif
</article>

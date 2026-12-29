<?php

function formatDuration($weeks) {
  return (int) $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
  return array_filter($courses, fn($course) => $course["level_name"] === $level);
}

function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . formatDuration($course["length_weeks"]) . ")",
    $courses
  );
}

function getTotalWeeks($courses) {
  return array_reduce($courses, fn($total, $course) => $total + (int) $course["length_weeks"], 0);
}

// Sample pictures live in images/, uploaded ones in uploads/
function imageSrc($image) {
  return str_starts_with($image, "images/") ? $image : "uploads/" . rawurlencode($image);
}

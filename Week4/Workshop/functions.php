<?php

// Format the course duration.
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Return courses that match the selected level.
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Create a list of course titles and durations.
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" .
            formatDuration((int) $course["category"]["Length"]) . ")",
        $courses
    );
}

// Calculate the total duration of all courses.
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) =>
            $total + (int) $course["category"]["Length"],
        0
    );
}

<article class="course-card">

    @if (!empty($resource['imageSrc']))
        <img
            src="{{ $resource['imageSrc'] }}"
            alt="{{ $resource['ImageAlt'] ?? '' }}"
        >
    @endif

    <div class="course-info">

        <span class="category">
            {{ $resource['CategoryName'] ?? 'No category' }}
        </span>

        <h3>{{ $resource['CourseTitle'] }}</h3>

        <p>{{ $resource['Description'] ?? '' }}</p>

        <div class="course-bottom">

            <strong>{{ $resource['Price'] ?? '' }}</strong>

            <span>
                {{ $resource['DurationWeeks'] ?? '' }} weeks
            </span>

        </div>

        <p>
            Level: {{ $resource['LevelName'] ?? 'Not specified' }}
        </p>

        <a href="edit.php?id={{ (int)$resource['CourseID'] }}">
            Edit
        </a>

        <a href="delete.php?id={{ (int)$resource['CourseID'] }}">
            Delete
        </a>

    </div>

</article>
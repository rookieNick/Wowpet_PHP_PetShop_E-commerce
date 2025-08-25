$(document).ready(function() {
    // Attach a click event handler to thumbnails
    $('.thumbnail').on('click', function() {
        // Get the `src` of the clicked thumbnail
        let newSrc = $(this).attr('src');

        // Update the `src` of the #image_preview
        $('#image_preview').attr('src', newSrc);

        // Hide the video iframe if visible
        $('#image_preview').show();
        $('#video_preview').hide();
    });

    $('.yt_thumbnail').on('click', function() {

        // Hide the video iframe if visible
        $('#video_preview').show();
        $('#image_preview').hide();
    });
});


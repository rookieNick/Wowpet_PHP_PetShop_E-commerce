$(() => {
    // Attach a click event to elements with the data-get attribute
    $('[data-get]').on('click', e => {
        e.preventDefault(); // Prevent default behavior

        const url = e.target.dataset.get; // Get the URL from data-get attribute

        if (url) {
            window.location.href = url; // Redirect to the specified URL
        } else {
            console.error('No URL specified in data-get attribute'); // Handle missing URL
        }
    });
});

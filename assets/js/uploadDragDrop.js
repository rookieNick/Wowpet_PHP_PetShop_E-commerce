$(document).ready(function () {
    const uploadArea = $('#uploadArea');
    const fileInput = $('#photos');
    const fileList = $('#fileList');
    const btnPrimary = $('.btn-primary'); // Get the button element
    const form = $('.form'); // Get the button element

    fileInput.on('change', function () {
        const files = Array.from(this.files);
        displayFiles(files);
    });

    uploadArea.on('dragover', function (e) {
        e.preventDefault();
        uploadArea.addClass('drag-over');
    });

    uploadArea.on('dragleave', function () {
        uploadArea.removeClass('drag-over');
    });

    uploadArea.on('drop', function (e) {
        e.preventDefault();
        uploadArea.removeClass('drag-over');
        const files = Array.from(e.originalEvent.dataTransfer.files);
        fileInput[0].files = e.originalEvent.dataTransfer.files; // Simulate file input change
        displayFiles(files);
    });

    function displayFiles(files) {
        // fileList.empty(); // Clear existing previews
        files.forEach((file) => {
            const img = $('<img>').addClass('file-preview').attr('src', URL.createObjectURL(file));
            fileList.append(img);
        });


        // Calculate the margin-top for the button
        const numFiles = fileList.children().length;
        let marginTopIncrease = 0;
        if (numFiles == 1) {
            marginTopIncrease = 100;

        } else {
            marginTopIncrease = Math.ceil((numFiles) / 5) * 100; // Increase by 100px for every 5 pictures
        }

        // Set the margin-top of the button
        btnPrimary.css('margin-top', (marginTopIncrease+50) + 'px');
        form.css('padding-bottom', (marginTopIncrease+50) + 'px');
        
    }

});

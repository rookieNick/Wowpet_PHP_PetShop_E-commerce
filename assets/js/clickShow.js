$(document).ready(function () {


    // Attach click event to the dropdown icons
    $('.drop_down_icon').on('click', function () {
        console.log("Dropdown icon clicked!"); // Debugging log
        const index = $(this).data('index'); // Get the index of the clicked icon
        console.log("Index:", index); // Debugging log for index

        // Find the corresponding supplies types using the data-index attribute
        const suppliesTypes = $(`.supplies-types[data-index="${index}"]`);
        console.log("Supplies types found:", suppliesTypes.length); // Debugging log for element count

        // Toggle the visibility of the supplies types
        suppliesTypes.slideToggle(300); // Smooth toggle effect

        // Toggle the "up" class on the arrow icon to indicate its state
        $(this).toggleClass('up');
    });
});

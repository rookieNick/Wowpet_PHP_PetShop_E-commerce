    //get current date
    var currentDate = new Date();

    var startDateInput = document.getElementById("startDate");
    var endDateInput = document.getElementById("endDate");

    //retrieve startDateStr from the hidden input field
    var startDateStr = document.getElementById("startDateStr").value;
    var endDateStr = document.getElementById("endDateStr").value;

    // //set default date range
    // if (!startDateStr.trim() && !endDateStr.trim()) { //if startDateStr is empty
    //     var firstDayOfMonth = new Date(currentDate.getFullYear(), currentDate.getMonth(), 2);
    //     startDateInput.valueAsDate = firstDayOfMonth;

    //     var lastDayOfMonth = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 1);
    //     endDateInput.valueAsDate = lastDayOfMonth;
    // }
    // else{
    //     // Populate the inputs from the hidden fields
    //     if (startDateStr.trim()) {
    //         startDateInput.value = startDateStr.split(' ')[0]; // Use only the date part
    //     }
    //     if (endDateStr.trim()) {
    //         endDateInput.value = endDateStr.split(' ')[0]; // Use only the date part
    //     }
    // }

    // Add event listener to startDate input field
    startDateInput.addEventListener("change", function() {
        var startDate = new Date(startDateInput.value);
        var endDate = new Date(endDateInput.value);
        if (startDate > endDate) {
            dateRangeError();
            startDateInput.valueAsDate = endDate; //set it back
        }
    });

    // Add event listener to EndDate input field
    endDateInput.addEventListener("change", function() {
        var startDate = new Date(startDateInput.value);
        var endDate = new Date(endDateInput.value);
        if (startDate > endDate) {
            dateRangeError();
            endDateInput.valueAsDate = startDate; //set it back
        }
    });

    function dateRangeError() {
        Swal.fire({
            icon: "error",
            title: "ERROR",
            text: "Start date cannot be greater than end date!",
            confirmButtonColor: "#5f91f1",
        });
    }

$(document).ready(function () {

    // Set maximum date of birth to today
    let today = new Date().toISOString().split("T")[0];
    $("#dob").attr("max", today);

    // Form submission validation
    $("#registrationForm").on("submit", function (event) {

        let error = "";

        let name = $("#fullname").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();
        let dob = $("#dob").val();
        let percentage = parseFloat($("#percentage").val());
        let address = $("#address").val().trim();

        // Name validation
        if (!/^[a-zA-Z ]{2,60}$/.test(name)) {
            error = "Please enter a valid full name.";
        }

        // Email validation
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            error = "Please enter a valid email address.";
        }

        // Phone validation
        else if (!/^[6-9][0-9]{9}$/.test(phone)) {
            error = "Enter a valid 10-digit Indian mobile number.";
        }

        // Date validation
        else if (!dob || dob > today) {
            error = "Please enter a valid date of birth.";
        }

        // Address validation
        else if (address.length < 5) {
            error = "Please enter your complete address.";
        }

        // Percentage validation
        else if (
            isNaN(percentage) ||
            percentage < 0 ||
            percentage > 100
        ) {
            error = "Percentage or CGPA must be between 0 and 100.";
        }

        // Checkbox validation
        else if (!$("#terms").is(":checked")) {
            error = "Please accept the declaration before submitting.";
        }

        // Display error
        if (error !== "") {
            event.preventDefault();
            $("#errorMessage").text(error);
            $("html, body").animate({
                scrollTop: $("#errorMessage").offset().top - 120
            }, 400);
        }

    });

    // Remove error message when user edits the form
    $("#registrationForm input, #registrationForm select, #registrationForm textarea")
        .on("input change", function () {
            $("#errorMessage").text("");
        });

});

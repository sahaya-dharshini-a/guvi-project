$(document).ready(function () {
    $("#registerForm").submit(function (e) {
        e.preventDefault(); // Prevent page refresh

        const email = $("#email").val().trim();
        const password = $("#password").val().trim();

        if (email === "" || password === "") {
            showAlert("All fields are required", "danger");
            return;
        }

        $.ajax({
            url: "php/register.php",
            type: "POST",
            dataType: "json",
            data: { email: email, password: password },
            success: function (response) {
                if (response.status === "success") {
                    showAlert(response.message, "success");
                    setTimeout(() => {
                        window.location.href = "login.html";
                    }, 1500);
                } else {
                    showAlert(response.message, "danger");
                }
            },
            error: function () {
                showAlert("Server error. Try again later.", "danger");
            }
        });
    });

    function showAlert(message, type) {
        $("#alert").removeClass("d-none alert-success alert-danger")
            .addClass(`alert-${type}`).text(message);
    }
});

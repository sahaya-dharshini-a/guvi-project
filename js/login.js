$(document).ready(function () {

  $("#loginBtn").click(function () {

    let email = $("#email").val();
    let password = $("#password").val();

    if (email === "" || password === "") {
      $("#message").html(
        '<div class="alert alert-danger">All fields are required</div>'
      );
      return;
    }

    $.ajax({
      url: "php/login.php",
      type: "POST",
      dataType: "json",
      data: {
        email: email,
        password: password
      },
      success: function (response) {

        if (response.status === "success") {
          // Save token in localStorage
          localStorage.setItem("token", response.token);
          localStorage.setItem("email", response.email);

          // Redirect
          window.location.href = "profile.html";
        } else {
          $("#message").html(
            '<div class="alert alert-danger">' + response.message + '</div>'
          );
        }
      },
      error: function () {
        $("#message").html(
          '<div class="alert alert-danger">Server error. Try again later.</div>'
        );
      }
    });

  });

});

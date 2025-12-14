$(document).ready(function () {

  let token = localStorage.getItem("token");
  let email = localStorage.getItem("email");

  // If not logged in
  if (!token || !email) {
    window.location.href = "login.html";
    return;
  }

  // Fetch profile
  $.ajax({
    url: "php/profile.php",
    type: "POST",
    dataType: "json",
    data: {
      action: "fetch",
      token: token,
      email: email
    },
    success: function (res) {
      if (res.status === "success" && res.data) {
        $("#age").val(res.data.age || "");
        $("#dob").val(res.data.dob || "");
        $("#contact").val(res.data.contact || "");
      }
    }
  });

  // Save / update profile
  $("#saveProfile").click(function () {

    let age = $("#age").val();
    let dob = $("#dob").val();
    let contact = $("#contact").val();

    $.ajax({
      url: "php/profile.php",
      type: "POST",
      dataType: "json",
      data: {
        action: "save",
        token: token,
        email: email,
        age: age,
        dob: dob,
        contact: contact
      },
      success: function (res) {
        if (res.status === "success") {
          $("#message").html(
            '<div class="alert alert-success">Profile saved successfully</div>'
          );
        } else {
          $("#message").html(
            '<div class="alert alert-danger">' + res.message + '</div>'
          );
        }
      },
      error: function () {
        $("#message").html(
          '<div class="alert alert-danger">Server error</div>'
        );
      }
    });

  });

});

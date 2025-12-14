function login() {
  $.ajax({
    url: "php/login.php",
    method: "POST",
    contentType: "application/json",
    data: JSON.stringify({
      email: $("#email").val(),
      password: $("#password").val()
    }),
    success: function(res) {
      let data = JSON.parse(res);
      if (data.status === "success") {
        localStorage.setItem("token", data.token);
        window.location = "profile.html";
      } else {
        alert("Login Failed");
      }
    }
  });
}

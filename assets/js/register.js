function register() {
  $.ajax({
    url: "php/register.php",
    method: "POST",
    contentType: "application/json",
    data: JSON.stringify({
      email: $("#email").val(),
      password: $("#password").val()
    }),
    success: function(res) {
      alert("Registered!");
      window.location = "login.html";
    }
  });
}

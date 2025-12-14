$("#profileForm").submit(function(e){
  e.preventDefault();

  $.post("php/profile.php", {
    age: $("#age").val(),
    dob: $("#dob").val(),
    contact: $("#contact").val(),
    token: localStorage.getItem("token")
  }, function(res){
    alert(res);
  });
});

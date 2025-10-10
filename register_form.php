<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="css/register.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="register-container">
    <center><a href="./index.html"><img src="img/logo.png" alt="Logo"></a></center>
    <div class="title">Registration</div>
    <div class="content">
        <form id="form" method="post" enctype="multipart/form-data">
            <div class="user-details">

                <!-- Username -->
                <div class="input-box username-box">
                    <span class="details">User Name :</span>
                    <input type="text" id="username" name="username" placeholder="Enter your name" autocomplete="off">
                    <p id="nameerror" class="text-danger"></p>
                    <div id="username-suggestions"></div>

                </div>

                <!-- Email -->
                <div class="input-box">
                    <span class="details">Email :</span>
                    <input type="text" id="email" name="email" placeholder="Enter your Email">
                    <p id="emailerror" class="text-danger"></p>
                </div>

                <!-- Phone Number -->
                <div class="input-box">
                    <span class="details">Phone Number :</span>
                    <input type="text" id="number" name="number" maxlength="10" placeholder="Enter your Phone Number">
                    <p id="numbererror" class="text-danger"></p>
                </div>

                <!-- City -->
                <div class="input-box">
                    <span class="details">City :</span>
                    <input type="text" id="city" name="city" placeholder="Enter your City">
                    <p id="cityerror" class="text-danger"></p>
                </div>

                <!-- Password -->
                <div class="input-box">
                    <span class="details">Password :</span>
                    <input type="password" id="password" name="password" placeholder="Enter your password">
                    <p id="passworderror" class="text-danger"></p>
                </div>

                <!-- Confirm Password -->
                <div class="input-box">
                    <span class="details">Confirm Password :</span>
                    <input type="password" id="cpassword" name="cpassword" placeholder="Confirm your password">
                    <p id="cpassworderror" class="text-danger"></p>
                </div>

                <!-- Profile Picture -->
                <div class="input-box">
                    <span class="details">Profile Picture:</span>
                    <input type="file" id="image" name="image">
                </div>

            </div>

            <div id="err" class="text-danger"></div>
            <div class="button">
                <input type="submit" value="Register" id="submit" name="submit">
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function(){
    $("#username-suggestions").hide();
    $("#nameerror").hide();
    // Username availability check + suggestions
    $('#username').on('keyup', function() {
        var username = $(this).val().trim();
        if(username.length>0){
            $.post('register.php', {check_username: username}, function(data){
                if(data.startsWith("Username already taken")){
                    $("#nameerror").text("Username already taken");
                    var suggestions = data.replace("Username already taken. Try: ","").split(",");
                    var html = "";
                    suggestions.forEach(function(s){
                       html += "<div class='username-suggest'>"+s.trim()+"</div>";
                    });
                    $("#username-suggestions").html(html).show();
                } else {
                    $("#username-suggestions").hide();
                    $("#nameerror").text("");
                }
            });
        } else {
            $("#username-suggestions").hide();
            $("#nameerror").text("");
        }
    });

    // Click handler for dynamically added suggestions
    $(document).on("click", ".username-suggest", function(){
        $("#username").val($(this).text());
        $("#username-suggestions").hide();
        $("#nameerror").text("");
    });

    // Hide suggestions if clicked outside
    $(document).click(function(e){
        if(!$(e.target).closest("#username, #username-suggestions").length)
            $("#username-suggestions").hide();
    });

    // AJAX form submit
    $("#form").on("submit", function(e){
        e.preventDefault();
        $("#nameerror, #emailerror, #numbererror, #cityerror, #passworderror, #cpassworderror, #err").html("");

        if(!validate()) return;

        var formData = new FormData(this);

        $.ajax({
            url: 'register.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response){
                response = response.trim();
                if(response === "success"){
                    alert("Registration successful!");
                    window.location.href = "login_form.php";
                } else if(response.includes("Username already taken")){
                    $("#nameerror").text(response);
                } else if(response.includes("email")){
                    $("#emailerror").text(response);
                } else if(response.includes("Password")){
                    $("#passworderror").text(response);
                } else {
                    $("#err").text(response);
                }
            },
            error: function(){
                $("#err").text("Something went wrong. Try again!");
            }
        });
    });

});

// Validation function
function validate(){
    var name = $("#username").val().trim();
    var email = $("#email").val().trim();
    var number = $("#number").val().trim();
    var city = $("#city").val().trim();
    var password = $("#password").val().trim();
    var cpassword = $("#cpassword").val().trim();
    var isValid = true;

    $("#nameerror,#emailerror,#numbererror,#cityerror,#passworderror,#cpassworderror").html("");

    if(name==""){ $("#nameerror").html("!Required Name."); isValid=false;}
    if(name.length<3 || name.length>20){ $("#nameerror").html("!Username must be 3-20 characters."); isValid=false;}
    if(!isNaN(name)){ $("#nameerror").html("!Username must contain only letters."); isValid=false;}

    if(email==""){ $("#emailerror").html("!Required Email."); isValid=false;}
    if(email.indexOf('@')<=0 || (email.charAt(email.length-4)!='.' && email.charAt(email.length-3)!='.')){ $("#emailerror").html("!Invalid Email format."); isValid=false;}

    if(number==""){ $("#numbererror").html("!Required Phone Number."); isValid=false;}
    if(number.length!=10 || isNaN(number)){ $("#numbererror").html("!Phone number must be 10 digits."); isValid=false;}

    if(city==""){ $("#cityerror").html("!Required City."); isValid=false;}

    var passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/;
    if(password==""){ $("#passworderror").html("!Password required."); isValid=false;}
    else if(!passwordRegex.test(password)){ $("#passworderror").html("Password must be at least 8 chars with uppercase, lowercase, number, special."); isValid=false;}

    if(cpassword==""){ $("#cpassworderror").html("!Confirm password required."); isValid=false;}
    else if(cpassword!=password){ $("#cpassworderror").html("!Confirm password does not match."); isValid=false;}

    return isValid;
}
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
     <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
     <style>
/* Importing Google font - Open Sans */
@import url("https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&display=swap");
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "poppins", sans-serif;
}

.auth-modal{
    position: fixed;
    width: 420px;
    height: 440px;
    background: rgba(0,0,0,.3);
    border: 2px solid rgba(255,255,255, .3);
    border-radius: 20px;
    box-shadow: 0 0 30px rgba(0,0,0,.3);
    backdrop-filter: blur(20px);
    color: #fff;
    inset: 0;
    margin: auto;
    display: flex;
    align-items: center;
    transition: height .2s ease;
}
.auth-modal .form-box{
  width: 100%;
  padding: 40px;
 }
 .form-box h2{
  font-size: 35px; 
  text-align: center;
}
.input-box{
  position: relative;
  height: 50px;
  width: 100%;
  margin: 30px 0;
}
.input-box input{
  width: 100%;
  height: 100%;
  background: transparent;
  border: 2px solid rgba(255,255,255, .3);
  outline: none;
  border-radius: 40px;
  font-size: 16px;
  color: #fff;
  padding: 20px 45px 20px 20px;
}
.input-box input::placeholder{
    color: #fff;
}

.input-box i{
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 20px;
}

.btn {
    width: 100%;
    height: 45px;
    border-radius: 40px;
    background: #fff;
    border: none;
    box-shadow: 0 0 10px rgba(0,0,0, .1);
    font-size: 16px;
    color: #222;
    font-weight: 500;
    cursor: pointer;
}

.btn:hover{
    color: #222;
}

.form-box p{
font-size: 14.5px;
text-align: center;
margin: 25px 0 10px;
}

.form-box p a{
    color: #fff;
    text-decoration: none;
    font-weight: 600;
}

form-box p a:hover{
    text-decoration: underline;
}

     </style>
</head>
<body>
    <div class="auth-modal">
     <div class="form-box register">
            <h2>Register</h2>
  <form action="auth_process.php" method="POST">
  <div class="input-box">
    <input type="text" name="name" placeholder="Name" required>
    <i class='bxr bx-user'></i> 
  </div>
  <div class="input-box">
    <input type="email" name="email" placeholder="Email" required>
    <i class='bx bxs-envelope'></i>
  </div>
  <div class="input-box">
    <input type="password" name="password" placeholder="Password" required>
    <i class='bx bxs-lock'></i>
  </div>
  <div class="input-box">
    <select name="role" required style="width: 100%; height: 50px; border-radius: 40px; border: 2px solid rgba(255,255,255,.3); background: transparent; color: #fff; font-size: 16px; padding-left: 20px; outline: none;">
      <option value="" disabled selected>Select Role</option>
      <option value="user">User</option>
      <option value="admin">Admin</option>
    </select>
    <i class='bx bx-user'></i>
  </div>
  <button type="submit" name="register_btn" class="btn">Register</button>
  <p class="liw">
    <p>Already have an account? <a href="login.php" class="login-link">Login</a></p>
</form>

        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
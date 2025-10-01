<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
     <style>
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

.auth-modal .remember-forgot{
    display: flex;
    justify-content: space-between;
    font-size: 14.5px;
    margin-right: -15px 0 15px;
}

.remember-forgot label input{
accent-color: #fff;
margin-right: -15px 0 15px;
}

.remember-forgot a{
    color: #fff;
    text-decoration: none;
}

.remember-forgot a:hover{
    text-decoration: underline;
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

.liw{
        font-size: 1.1rem;
        margin-top: 0.5rem;
        text-align: center;
    }
.icons{
        text-align: center;
    
}
.icons i{
        color: rgba(125,125,235);
        padding: 0.8rem 1.5rem;
        border:10px;
        font-size: 1.5rem;
        cursor: pointer;
        border: 2px solid #dfe9f5;
        margin-top: 0 15px;
        transition: 1s;
 }
.icons i:hover{
        background-color: #07001f;
        font-size: 1.6rem;
        border: 2px solid rgba(125,125,235);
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
    color: #222;
}

     </style>
</head>
<body>
    <div class="auth-modal">
        <div class="form-box login">
            <h2>Login</h2>
            <form action="auth_process.php" method="POST">
                <diV class="input-box">
                    <input type="text" name="email" placeholder="Email" required>
                    <i class='bx bxs-envelope'></i>
                </diV>
                <diV class="input-box">
                    <input type="password" name="password" placeholder="Password" required>
                    <i class='bx bxs-lock'></i>
                </diV>
                <div class="remember-forgot">
                    <label><input type="checkbox">Remember me</label>
                    <a href="forgot.php">Forgot password?</a>
                </div>
                <button type="submit" name="login_btn" class="btn">Login</button>
                <p class="liw">
            log in with:
        </p>
        <div class="icons">
            <a href="https://www.google.co.ke/"><i class="fab fa-google"></i></a>
            <a href="https://www.facebook.com/"><i class="fab fa-facebook"></i></a>
            <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
            <a href="https://www.tiktok.com/"><i class="fab fa-tiktok"></i></a>
        </div>
                <p>Don't have an account? <a href="register.php" class="register-link">Register</a></p>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
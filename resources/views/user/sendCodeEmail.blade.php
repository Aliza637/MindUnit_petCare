<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Reset Password</title>

<style>
  :root {
    --main-gold: #D4AF37;
    --main-orange: #FF8C00;
    --main-brown: #8B4513;
    --main-gradient: linear-gradient(45deg, var(--main-gold), var(--main-orange));
  }

  html, body {
    margin: 0;
    padding: 0;
    overflow-x: hidden;
    font-family: 'Poppins', sans-serif, Arial, sans-serif;
    background: linear-gradient(135deg, #fff8e7 0%, #ffe6a7 100%);
    min-height: 100vh;
    color: #333;
  }

  .email-container {
    max-width: 600px;
    background: white;
    margin: 2rem auto;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    border-top: 6px solid var(--main-gold);
    text-align: center;
  }

  .logo {
    margin-bottom: 1.5rem;
  }
  .logo img {
    max-width: 160px;
    height: auto;
  }

  h1 {
    color: var(--main-brown);
    font-weight: 700;
    font-size: 2rem;
    margin-bottom: 1rem;
    background: var(--main-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  p {
    font-size: 1.1rem;
    line-height: 1.5;
    margin-bottom: 2rem;
  }



  .footer {
    font-size: 0.85rem;
    color: #777;
    text-align: center;
    margin-top: 3rem;
  }
  .navbar-brand {
  display: inline-block;

  padding-top: 0.3125rem;
  padding-bottom: 0.3125rem;
  margin-right: 1rem;
  font-size: 1.25rem;
  line-height: inherit;
  white-space: nowrap; 
  text-decoration: none; 

}
.navbar-brand .code{
    display:flex;
    justify-content:center;
}
  .navbar-brand:hover, .navbar-brand:focus,.navbar-brand h1 {
    text-decoration: none; 
    color:#000;
    font-family: Serif;}

</style>
</head>
<body>

  <div class="email-container">

    <div class="logo ">
    <a class="navbar-brand text-dark " href="{{ url('/') }}">
    <div class="code">
    <span class=" mr-2 text-primary"></span><h1> 🐾 Pet Care</h1>
    </div>
    </a>
    </div>

    <h1>{{$details['title']}}</h1>
    <p>{{$details['message']}}</p>

   

    <div class="footer">
      If you did not request a password reset, please ignore this email.
    </div>
  </div>

</body>
</html>

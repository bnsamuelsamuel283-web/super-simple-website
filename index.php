<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Epako Secondary School</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, Helvetica, sans-serif;
}

body{
background:#f4f4f4;
}

header{
background:#003366;
color:white;
padding:20px;
text-align:center;
}

nav{
background:#00509E;
}

nav ul{
display:flex;
justify-content:center;
list-style:none;
}

nav ul li{
margin:15px;
}

nav ul li a{
color:white;
text-decoration:none;
font-weight:bold;
}

nav ul li a:hover{
color:yellow;
}

.hero{
background:url('https://images.unsplash.com/photo-1509062522246-3755977927d7') center/cover;
height:400px;
display:flex;
justify-content:center;
align-items:center;
color:white;
font-size:40px;
font-weight:bold;
text-shadow:2px 2px 5px black;
}

section{
padding:50px;
}

.about,
.academics,
.news,
.contact{
background:white;
margin:20px;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.2);
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
}

.card{
background:#e9f5ff;
padding:20px;
border-radius:10px;
text-align:center;
}

footer{
background:#003366;
color:white;
text-align:center;
padding:20px;
margin-top:20px;
}

button{
background:#003366;
color:white;
padding:12px 20px;
border:none;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#00509E;
}

input, textarea{
width:100%;
padding:10px;
margin-top:10px;
margin-bottom:15px;
}

</style>

</head>

<body>

<header>

<h1>Epako Secondary School</h1>

<p>Knowledge • Discipline • Excellence</p>

</header>

<nav>

<ul>

<li><a href="#">Home</a></li>

<li><a href="#about">About</a></li>

<li><a href="#academics">Academics</a></li>

<li><a href="#news">News</a></li>

<li><a href="#contact">Contact</a></li>

</ul>

</nav>

<div class="hero">

Welcome to Epako Secondary school School

</div>

<section id="about">

<div class="about">

<h2>About Our School</h2>

<br>

<p>

Epako Secondary School is committed to academic excellence,

innovation, leadership and character development.

We prepare learners for university and the modern workplace.

</p>

</div>

</section>

<section id="academics">

<div class="academics">

<h2>Academic Departments</h2>

<br>

<div class="cards">

<div class="card">

<h3>Science</h3>

<p>Biology, Chemistry, Physics</p>

</div>

<div class="card">

<h3>Mathematics</h3>

<p>Pure Mathematics and Statistics</p>

</div>

<div class="card">

<h3>Humanities</h3>

<p>History, Geography and Languages</p>

</div>

<div class="card">

<h3>Commerce</h3>

<p>Accounting, Business Studies and Economics</p>

</div>

</div>

</div>

</section>

<section id="news">

<div class="news">

<h2>Latest News</h2>

<br>

<ul>

<li>Admissions for 2027 are now open.</li>

<li>Science Fair will be held on 15 August.</li>

<li>Inter-school football tournament begins next month.</li>

<li>Parents meeting every first Friday of the month.</li>

</ul>

</div>

</section>

<section id="contact">

<div class="contact">

<h2>Contact Us</h2>

<br>

<form>

<input type="text" placeholder="Your Name">

<input type="email" placeholder="Email Address">

<textarea rows="5" placeholder="Your Message"></textarea>

<button type="submit">Send Message</button>

</form>

</div>

</section>

<footer>

<h3>Epako Secondary School</h3>

<p>Email: info@futurestars.edu</p>

<p>Phone: +264 6255555</p>

<p>© 2026 All Rights Reserved.</p>

</footer>

</body>

</html>
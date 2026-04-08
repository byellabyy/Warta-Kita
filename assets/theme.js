const toggle = document.getElementById("themeToggle");

const savedTheme = localStorage.getItem("theme");

if(savedTheme === "dark"){
document.body.classList.add("dark");
toggle.innerHTML = "☀️";
}

toggle.addEventListener("click", () => {

document.body.classList.toggle("dark");

if(document.body.classList.contains("dark")){
localStorage.setItem("theme","dark");
toggle.innerHTML="☀️";
}else{
localStorage.setItem("theme","light");
toggle.innerHTML="🌙";
}

});
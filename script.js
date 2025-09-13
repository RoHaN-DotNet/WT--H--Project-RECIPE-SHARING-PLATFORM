let navbar = document.querySelector('.header .flex .navbar');

document.querySelector('#menu-btn').onclick = () =>{
   navbar.classList.toggle('active');
   profile.classList.remove('active');
}

let profile = document.querySelector('.header .flex .profile');

document.querySelector('#user-btn').onclick = () =>{
   profile.classList.toggle('active');
   navbar.classList.remove('active');
}
window.onscroll = () =>{
   profile.classList.remove('active');
   navbar.classList.remove('active');
}


//comment 
let commentsBox = document.getElementById('comments-box');
let toggleBtn = document.querySelector('.toggle-btn');

toggleBtn.onclick = () => {
    commentsBox.classList.toggle('active');
};

window.onscroll = () => {
    commentsBox.classList.remove('active');
};


//profile picture show 
/*
document.getElementById('profile_pic_input').addEventListener('change', function(e){
    const file = e.target.files[0];
    if(!file) return;
    const reader = new FileReader();
    reader.onload = function(ev){
        document.getElementById('profile_preview').src = ev.target.result;
    };
    reader.readAsDataURL(file);
});

*/





let images = Array.from(document.querySelectorAll('.image'));
let lightbox = document.querySelector('.lightbox');
let close_btn = document.querySelector('.close_btn');
let prev_btn = document.querySelector('.prev_btn');
let next_btn = document.querySelector('.next_btn');
let lightbox_image = document.querySelector('.lightbox_image');
let current_index = 0;

function showImage(index){
    if(index == images.length){
        current_index = 0;
    }
    if(index == - 1){
        current_index = images.length - 1;
    }
    lightbox_image.src = images[current_index].src;
}

images.forEach(function(img, index){
    img.addEventListener("click", function(){
        current_index = index;
        lightbox.style.display = "block";
        showImage(current_index);
    })
})

close_btn.addEventListener("click", function(){
    lightbox.style.display = "none";
})

prev_btn.addEventListener("click", function(){
    showImage(--current_index);
})

next_btn.addEventListener("click", function(){
    showImage(++current_index);
})
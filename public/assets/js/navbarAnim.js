/*
Author : Taufiq Raw
Version : 2.5
Pure JS Nav Animation
*/
const animTime = 300;

function throttleFunc(delay, fn) {
    let timerId;
    return function (...args) {
      if (timerId) {
            clearTimeout(timerId);
  }
      timerId = setTimeout(() => {
            fn(...args);
            timerId = null;
      }, delay);
    }
}

const header = document.querySelector('#header');
const navBrand = document.querySelector('.navbar-brand').children[0];
const fontHeader = document.querySelectorAll('#header .text-white');
console.log(fontHeader)
header.isAnimate = false;
header.scrolled = false;

function smallTransition(){
    header.isAnimate = true;
    header.scrolled = true;
    setTimeout(()=>{
        header.isAnimate = false;
        header.classList.remove('anim-bg-white');
        navBrand.classList.remove('anim-h3');
        header.classList.add('py-0', 'bg-white');
        navBrand.classList.add('py-0' );
        if(window.pageYOffset>75 && !header.scrolled && !header.isAnimate){
            smallTransition();
        }else if(window.pageYOffset<75 && header.scrolled && !header.isAnimate){
            bigTransition();
        }
    },animTime);
    header.classList.remove('bg-transparent')
    header.classList.add('anim-bg-white');
    navBrand.classList.remove('h1', 'text-white')
    navBrand.classList.add('anim-h3', 'h3', 'text-black' );
    fontHeader.forEach(el=>{
        el.classList.remove('text-white');
        el.classList.add('text-black');
    })
}
function bigTransition(){
    header.isAnimate = true;
    header.scrolled = false;
    setTimeout(()=>{
        header.isAnimate = false;
        header.classList.remove('anim-bg-transparent');
        navBrand.classList.remove('anim-h1');
        header.classList.remove('py-0');
        navBrand.classList.remove('py-0');
        header.classList.add('bg-transparent');
        if(window.pageYOffset>75 && !header.scrolled && !header.isAnimate){
            smallTransition();
        }else if(window.pageYOffset<75 && header.scrolled && !header.isAnimate){
            bigTransition();
        }
    },animTime);
    header.classList.remove('bg-white')
    header.classList.add('anim-bg-transparent' );
    navBrand.classList.remove('h3', 'text-black')
    navBrand.classList.add('anim-h1', 'h1', 'text-white');
    fontHeader.forEach(el=>{
        el.classList.remove('text-black')
        el.classList.add('text-white')
    })
}

document.addEventListener('scroll', throttleFunc(10, e=>{
    if(window.pageYOffset>75 && !header.scrolled && !header.isAnimate){
        smallTransition();
    }else if(window.pageYOffset<75 && header.scrolled && !header.isAnimate){
        bigTransition();
    }
}));


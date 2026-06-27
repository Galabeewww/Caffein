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


/* the layout in html MUST be
    -----------------
    |    article    |
    |   ---------   |
    |   |  img  |   |
    |   ---------   |
    | ------------- |
    | |  section  | |
    | ------------- |
    -----------------
    the placement doesnt matter, only the child-parent thats matter
    if you dont use img, you can use .content
*/

const images = document.querySelectorAll('article img') || document.querySelectorAll('article .content');
const articles = document.querySelectorAll('article');
const contents = document.querySelectorAll('section')

contents.forEach(function(el){el.classList.add('hide')})
articles.forEach(function(el){el.classList.add('hide')})
images.forEach(function(el){el.classList.add('hide')})


function visibilitySetter(elements = []){
  const arrayOfFn = []

  function createFunc(element,i){
      return function(){
      if(element.getBoundingClientRect().y<(window.screen.height*(1/2))){
          element.classList.remove('hide')
          element.children[1].classList.remove('hide');
          element.children[0].children[0].classList.remove('hide');
          element.children[1].classList.add(i%2==0?'appear-right':'appear-left');
          element.children[0].children[0].classList.add('appear-bottom')
          element.classList.add('appear')
          }
      }
  }

  for(let i=0; i<elements.length; i++){
      arrayOfFn.push(createFunc(elements[i],i+1));
  }
  return arrayOfFn;
}

let articleVisible = visibilitySetter(articles);

document.addEventListener('scroll', throttleFunc(15, e=>{
  articleVisible.forEach(el=>el());
}));
articleVisible.forEach(el=>el());
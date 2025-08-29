
const text = "Sheetal Gupta";
  let index = 0;
  const typingElement = document.getElementById("typing-name");

  function type() {
    if (index < text.length) {
      typingElement.innerHTML += text.charAt(index);
      index++;
      setTimeout(type, 70); 
    }
  }

  window.onload = type;

const tabLinks = document.getElementsByClassName("tab-links");
const tabContents = document.getElementsByClassName("tab-contents");

function opentab(tabName) {
    for (tabLink of tabLinks) {
        tabLink.classList.remove("active-link");
    }
    for (tabContent of tabContents) {
        tabContent.classList.remove("active-tab");
    }
    event.currentTarget.classList.add("active-link");
    document.getElementById(tabName).classList.add("active-tab");
}

let sidemenu = document.getElementById("sidemenu");
function openmenu() {
    sidemenu.style.right = "0px";
}

function closemenu() {
    sidemenu.style.right = "-200px";
}

// js for contact Section....................................
const scriptURL = 'https://script.google.com/macros/s/AKfycbweCFD6NbHv5vADFx4iAxluGCHECaFtYweYkwDt7aKXz_F8sR19R85MLaVxUKG824eYdA/exec';
        const form = document.forms['submit-to-google-sheet'];
        const msg = document.getElementById('msg');

        form.addEventListener('submit', e => {
            e.preventDefault()
            fetch(scriptURL, { method: 'POST', body: new FormData(form) })
                .then(response => {
                    msg.innerHTML = "Message sent Successfully";
                    setTimeout(function () {
                        msg.innerHTML = "";
                    }, 2000);
                    form.reset();
                })
                .catch(error => console.error('Error!', error.message))
        })
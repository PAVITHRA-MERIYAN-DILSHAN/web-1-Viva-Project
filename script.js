function changeView() {
   var signInBox = document.getElementById("signInBox");
   var signUpBox = document.getElementById("signUpBox");

   signInBox.classList.toggle("d-none");
   signUpBox.classList.toggle("d-none");
}

function signup() {
   var fname = document.getElementById("fname");
   var lname = document.getElementById("lname");
   var email = document.getElementById("email");
   var password = document.getElementById("password");
   var mobile = document.getElementById("mobile");
   var gender = document.getElementById("gender");

   var form = new FormData();
   form.append("f", fname.value);
   form.append("l", lname.value);
   form.append("e", email.value);
   form.append("p", password.value);
   form.append("m", mobile.value);
   form.append("g", gender.value);

   var request = new XMLHttpRequest();

   request.onreadystatechange = function () {
      if (request.status == 200 && request.readyState == 4) {
         var response = request.responseText
         if (response == "success") {
            document.getElementById("msg").innerHTML = "Registeration Successfull!";
            document.getElementById("msg").className = "alert alert-success";
            document.getElementById("msgdiv").className = "d-block";
            changeView();

         } else {
            document.getElementById("msg").innerHTML = response;
            document.getElementById("msgdiv").className = "d-block";
         }
      }
   }

   request.open("POST", "signUpProcess.php", true);

   request.send(form);


}

function signin() {
   var email = document.getElementById("email2");
   var password = document.getElementById("password2");
   var rememberMe = document.getElementById("rememberMe");


   var form = new FormData();
   form.append("e", email.value);
   form.append("p", password.value);
   form.append("r", rememberMe.checked);

   var request = new XMLHttpRequest

   request.onreadystatechange = function () {
      if (request.status == 200 && request.readyState == 4) {
         var response = request.responseText
         if (response == "success") {
            window.location = "buyPage.php";
         } else {
            document.getElementById("msg1").innerHTML = response;
            document.getElementById("msgdiv1").className = "d-block";
         }
      }
   }

   request.open("POST", "signinProcess.php", true);
   request.send(form);

}

var forgotPasswordModal;

function forgotPassword() {


   var email = document.getElementById("email2");

   var request = new XMLHttpRequest();

   request.onreadystatechange = function () {
      if (request.status == 200 && request.readyState == 4) {
         var response = request.responseText

         if (response == "Success") {
            alert("Verification code has sent successfully to your email.");
            var modal = document.getElementById("fpmodal");
            forgotPasswordModal = new bootstrap.Modal(modal);
            forgotPasswordModal.show();
         } else {
            document.getElementById("msg1").innerHTML = response;
            document.getElementById("msgdiv1").className = "d-block";
         }
      }
   }

   request.open("GET", "forgotPasswordProcess.php?e=" + email.value, true);
   request.send();
}

function showPassword1() {
   var textField = document.getElementById("np");
   var button = document.getElementById("npb");

   if (textField.type == "password") {
      textField.type = "text";
      button.innerHTML = "Hide";
   } else {
      textField.type = "password";
      button.innerHTML = "show";
   }
}

function showPassword() {
   var textField = document.getElementById("rp");
   var button = document.getElementById("rpb");

   if (textField.type == "password") {
      textField.type = "text";
      button.innerHTML = "Hide";
   } else {
      textField.type = "password";
      button.innerHTML = "show";
   }
}

function payment() {

   var r = new XMLHttpRequest();

   r.onreadystatechange = function () {

      if (r.readyState == 4) {
         var text = r.responseText;
         //alert(text);

         var obj = JSON.parse(text);

         // Payment completed. It can be a successful failure.
         payhere.onCompleted = function onCompleted(orderId) {
            console.log("Payment completed. OrderID:" + orderId);
             window.location.href = "home.php";
            // Note: validate the payment and show success or failure page to the customer
         };

         // Payment window closed
         payhere.onDismissed = function onDismissed() {
            // Note: Prompt user to pay again or show an error page
            console.log("Payment dismissed");
         };

         // Error occurred
         payhere.onError = function onError(error) {
            // Note: show an error page
            console.log("Error:" + error);
         };
         // Put the payment variables here
         var payment = {
            "sandbox": true,
            "merchant_id": "1227199",    // Replace your Merchant ID
            "return_url": "http://localhost/web01/buyPage.php",     // Important
            "cancel_url": "http://localhost/web01/buyPage.php",     // Important
            "notify_url": "http://localhost/web01/paymentProcess.php",
            "order_id": obj["order_id"],
            "items": obj["items"],
            "amount": obj["amount"],
            "currency": obj["currency"],
            "hash": obj["hash"], // *Replace with generated hash retrieved from backend
            "first_name": obj["first_name"],
            "last_name": obj["last_name"],
            "email": obj["email"],
            "phone": obj["phone"],
            "address": obj["address"],
            "city": obj["city"],
            "country": obj["country"],
           // "delivery_address": "No. 46, Galle road, Kalutara South",
          //  "delivery_city": "Kalutara",
           // "delivery_country": "Sri Lanka",
           // "custom_1": "",
          //  "custom_2": ""

         };


         // Show the payhere.js popup, when "PayHere Pay" is clicked
         //document.getElementById('payhere-payment').onclick = function () {
         payhere.startPayment(payment);
         // };
      };


   };


   r.open("GET", "paymentProcess.php", true);
   r.send();

}


function resetPassword() {

   var email = document.getElementById("email2");
   var newPassword = document.getElementById("np");
   var retypePassword = document.getElementById("rp");
   var verificationCode = document.getElementById("vcode");

   var form = new FormData();

   form.append("e", email.value);
   form.append("np", newPassword.value);
   form.append("rp", retypePassword.value);
   form.append("v", verificationCode.value);

   var request = new XMLHttpRequest();

   request.onreadystatechange = function () {
      if (request.status == 200 && request.readyState == 4) {
         var response = request.responseText

         if (typeof Swal !== 'undefined') {
            if (response == "success") {
               Swal.fire({
                  icon: 'success',
                  title: 'Password Updated!',
                  text: 'Password Updated Successfully',
                  confirmButtonColor: '#007bff',
                  background: 'rgba(30,40,60,0.95)',
                  color: '#fff'
               });
               if (!forgotPasswordModal) {
                  var modal = document.getElementById("fpmodal");
                  forgotPasswordModal = new bootstrap.Modal(modal);
               }
               forgotPasswordModal.hide();
            } else {
               Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: response,
                  confirmButtonColor: '#e74c3c',
                  background: 'rgba(30,40,60,0.95)',
                  color: '#fff'
               });
            }
         } else {
            Swal.fire({
               icon: 'error',
               title: 'Error',
               text: response,
               confirmButtonColor: '#e74c3c',
               background: 'rgba(30,40,60,0.95)',
               color: '#fff'
            });
         }
      }
   }

   request.open("POST", "resetPasswordProcess.php", true);
   request.send(form);

}

function signout() {

   var request = new XMLHttpRequest();

   request.onreadystatechange = function () {
      if (request.status == 200 && request.readyState == 4) {
         var response = request.responseText;
         if (response == "success") {
            window.location.reload();
         }
      }
   }

   request.open("POST", "signoutProcess.php", true);
   request.send();
}

function showPassword3() {
   //alert("ok");


   var pw = document.getElementById("pw");
   var pwicon = document.getElementById("pwi");

   if (pw.type == "password") {
      pw.type = "text";
      pwicon.className = "bi bi-eye-fill text-white";

   } else {
      pw.type = "password";
      pwicon.className = "bi bi-eye-slash-fill text-white";

   }

}







function changeStatus(id) {

   var request = new XMLHttpRequest();

   request.onreadystatechange = function () {
      if (request.status == 200 && request.responseText == 4) {
         var response = request.responseText;
         if (response == "Deactivated" || response == "Activated") {
            window.location.reload();
         } else {
            alert(response);
         }
      }
   }

   request.open("GET", "changeStatusProcess.php?id=" + id, true);
   request.send();

}

function sort1(x) {

   var search = document.getElementById("s");
   var time = "0";

   if (document.getElementById("n").checked) {
      time = "1";
   } else if (document.getElementById("o").checked) {
      time = "2";
   }

   var qty = "0";

   if (document.getElementById("h").checked) {
      qty = "1";
   } else if (document.getElementById("l").checked) {
      qty = "2";

   }

   var condition = "0";

   if (document.getElementById("b").checked) {
      condition = "1";
   } else if (document.getElementById("u").checked) {
      condition = "2";

   }

   var form = new FormData();
   form.append("s", search.value);
   form.append("t", time);
   form.append("q", qty);
   form.append("c", condition);
   form.append("page", x);

   var request = new XMLHttpRequest();

   request.onreadystatechange = function () {
      if (request.status == 200 && request.readyState == 4) {
         var response = request.responseText;
         document.getElementById("sort").innerHTML = response;
      }
   }

   request.open("POST", "sortProcess.php", true);
   request.send(form);
}

function cleraSort() {
   window.location.reload();
}


//admin//

// ELEMENT
function elm(x) {
   var target = x.substring(1);
   var type = x.charAt(0);
   if (type == '#') {
      return document.getElementById(target);
   } else if (type == '.') {
      return document.getElementsByClassName(target);
   } else {
      return document.getElementsByTagName(x);
   }
}

// ACCOUNT CLICK
window.onclick = function () {
   elm(".accountLinks")[0].style.display = 'none';
};

// SUB MENU
if (elm(".has-submenu")) {
   for (var i = 0, len = elm(".has-submenu").length; i < len; i++) {
      elm(".has-submenu")[i].onclick = function (e) {
         e.stopPropagation();
         toggle(this.nextElementSibling);
      }
   }
}

// BTN SWITCH
if (elm(".checkAll") != undefined) {
   for (var i = 0, len = elm(".checkAll").length; i < len; i++) {
      var target = elm(".checkAll")[i].getAttribute("target");
      if (elm(target)[i] != undefined) {
         elm(".checkAll")[i].onchange = function () {
            var checked = this.checked;
            for (var i = 0, len = elm(target).length; i < len; i++) {
               elm(target)[i].checked = checked;
            }
         }
      }
   }
}

// MENU ICON CLICK
if (elm(".menuIcon")) {
   elm(".menuIcon")[0].onclick = function () {
      elm(".container")[0].classList.toggle("is-click");
   };
}

// INPUT IMG
function getImg(x) {
   if (x.files.length > 0) {
      var fr = new FileReader();
      var imgSrc = null;
      var parent = x.parentElement;
      fr.onload = function (e) {
         imgSrc = e.target.result;
         if (parent.getElementsByTagName("img").length > 0) {
            parent.removeChild(parent.getElementsByTagName("img")[0]);
         }
         var img = document.createElement("img");
         img.setAttribute("src", imgSrc);
         img.style.width = "80px";
         img.style.verticalAlign = "top";
         parent.appendChild(img);
      }
      fr.readAsDataURL(x.files[0]);
   }
}

// NEW INPUT
for (var i = 0, len = elm(".btnNewInput").length; i < len; i++) {
   elm(".btnNewInput")[i].onclick = function () {
      findClosest(this, elm(".inputGroup")).nextElementSibling.classList.remove("hide");
   };
}

// SUB LIST
if (elm(".btnCaret")) {
   for (var i = 0, len = elm(".btnCaret").length; i < len; i++) {
      elm(".btnCaret")[i].onclick = function () {
         var row = findClosest(this, elm(".row"));
         row.classList.toggle("is-active");
      }
   }
}
if (elm(".caretAll")) {
   for (var i = 0, len = elm(".caretAll").length; i < len; i++) {
      elm(".caretAll")[i].onchange = function () {
         var stt = this.checked;
         var table = findClosest(this, elm(".table"));
         var row = findChildren(table, elm(".row"));
         for (var i = 0, len = row.length; i < len; i++) {
            if (stt) {
               row[i].classList.add("is-active");
            } else {
               row[i].classList.remove("is-active");
            }
         }
      }
   }
}

// SORT
if (elm(".titleSelect") != undefined) {
   for (var i = 0, len = elm(".titleSelect").length; i < len; i++) {
      elm(".titleSelect")[i].onclick = function (e) {
         e.stopPropagation();
         this.classList.toggle("is-active");
      }
   }
}
window.onclick = function () {
   for (var i = 0, len = elm(".titleSelect").length; i < len; i++) {
      elm(".titleSelect")[i].classList.remove("is-active");
   }
}


// FILTER
if (elm('.btnFilter') != undefined) {
   for (var i = 0, len = elm('.btnFilter').length; i < len; i++) {
      elm('.btnFilter')[i].onclick = function () {
         elm('.boxFilter')[0].classList.toggle('is-active');
      }
   }
}

// PRICE BAR
var slider = document.getElementById('filterPrice');
var rangeValue = document.getElementsByClassName('rangeValue');

noUiSlider.create(slider, {
   start: [0, 100],
   connect: true,
   range: {
      'min': 0,
      'max': 100
   }
});

slider.noUiSlider.on('update', function (values) {
   for (var i = 0, len = values.length; i < len; i++) {
      rangeValue[i].setAttribute('value', values[i]);
   }
   values = values.map(function (x) {
      return parseInt(x);
   });
   // AJAX HERE
   //     $.ajax({
   //         url: 'ajax.php',
   //         type: 'GET',
   //         data: {},
   //         success: function(){

   //         }
   //     });  
});

for (var i = 0, len = rangeValue.length; i < len; i++) {
   rangeValue[i].addEventListener('change', function () {
      var v = [];
      for (var i = 0, len = rangeValue.length; i < len; i++) {
         v[i] = rangeValue[i].value;
      }
      slider.noUiSlider.set(v);
      // AJAX HERE
      console.log(v);
   });
}

var noUihandle = elm('.noUi-handle');
if (noUihandle != undefined) {
   for (var i = 0, len = noUihandle.length; i < len; i++) {
      noUihandle[i].addEventListener('click', function () {
         var v = slider.noUiSlider.get();
         // AJAX HERE
         console.log(v);
      });
   }
}

//FIND PARENT
function findClosest(x, parent) {
   do {
      if (parent.length > 0) {
         for (var i = 0, len = parent.length; i < len; i++) {
            if (x.isSameNode(parent[i])) {
               return x;
            }
         }
      } else {
         if (x.isSameNode(parent)) {
            return x;
         }
      }
   } while (x = x.parentElement);
}

// FIND CHILDREN
function findChildren(x, y) {
   var arr = [];
   if (y.length > 0) {
      for (var i = 0, len = y.length; i < len; i++) {
         if (x.isSameNode(findClosest(y[i], x))) {
            arr.push(y[i]);
         }
      }
   } else {
      if (x.isSameNode(findClosest(y, x))) {
         arr.push(y);
      }
   }
   return arr;
}

//RENDER HTML
function renderHTML(x, content) {
   var tag = document.createElement(x);
   tag.append(content);
   return tag;
}

//TOGGLE
function toggle(x) {
   var css = window.getComputedStyle(x, null);
   if (css.getPropertyValue("display") == 'none') {
      x.style.display = 'block';
   } else {
      x.style.display = 'none';
   }
}


//SLIDE	
function slideToggle(el) {
   var elCss = window.getComputedStyle(el, null);
   if (elCss.getPropertyValue("height") == 0 + 'px') {
      el.style.height = el.scrollHeight + "px";
   } else {
      el.style.height = 0;
   }
}

function extend(o1, o2) {
   if (o1 instanceof Array) {
      var result = [];
      // RESULT = O1
      for (var i = 0, len = o1.length; i < len; i++) {
         result.push(o1[i]);
      }
      // RESULT = O2
      for (var i = 0, len = o2.length; i < len; i++) {
         if (result.indexOf(o2[i]) < 0) {
            result.push(o2[i]);
         }
      }
   } else if (typeof o1 == 'object') {
      var result = {};
      var o1Keys = Object.keys(o1);
      for (var i = 0, len = o1Keys.length; i < len; i++) {
         result[o1Keys[i]] = o1[o1Keys[i]];
      }
      var o2Keys = Object.keys(o2);
      for (var i = 0, len = o2Keys.length; i < len; i++) {
         result[o2Keys[i]] = o2[o2Keys[i]];
      }
   }
   return result;
}
function extend2(o1, o = []) {
   var result = o1;
   for (var i = 0, len = o.length; i < len; i++) {
      var result = extend(result, o[i]);
   }
   return result;
}





// console.log(findClosest(elm("#test"),elm("ul")));



//admin//



function adminVerification() {

   // alert("OK");

   var email = document.getElementById("e");

   var form = new FormData();
   form.append("e", email.value);

   var request = new XMLHttpRequest();

   request.onreadystatechange = function () {
      if (request.status == 200 && request.readyState == 4) {
         var response = request.responseText;
         if (response == "Success") {
            Swal.fire({
               icon: 'info',
               title: 'Check your email!',
               text: 'Please take a look at your email to find the VERIFICATION CODE.',
               confirmButtonColor: '#007bff',
               background: 'rgba(30,40,60,0.95)',
               color: '#fff'
            });
            var adminVerificationModal = document.getElementById("adminVerificationModal");
            avm = new bootstrap.Modal(adminVerificationModal);
            avm.show();
         } else {
            Swal.fire({
               icon: 'error',
               title: 'Error',
               text: response,
               confirmButtonColor: '#e74c3c',
               background: 'rgba(30,40,60,0.95)',
               color: '#fff'
            });
         }
      }
   }
   request.open("POST", "adminVerificationProcess.php", true);
   request.send(form);
}

function verify() {

   var code = document.getElementById("vcode");

   var form = new FormData();
   form.append("vc", code.value);

   var request = new XMLHttpRequest();

   request.onreadystatechange = function () {
      if (request.status == 200 && request.readyState == 4) {
         var response = request.responseText;
         if (response == "success") {
            avm.hide();
            window.location = "adminPanel.php";
         } else {
            Swal.fire({
               icon: 'error',
               title: 'Error',
               text: response,
               confirmButtonColor: '#e74c3c',
               background: 'rgba(30,40,60,0.95)',
               color: '#fff'
            });
         }
      }
   }

   request.open("POST", "verificationProcess.php", true);
   request.send(form);


}



'use strict';

const header = document.querySelector('header');
const nav = document.querySelector('nav');
const navbarMenuBtn = document.querySelector('.navbar-menu-btn');

const navbarForm = document.querySelector('.navbar-form');
const navbarFormCloseBtn = document.querySelector('.navbar-form-close');
const navbarSearchBtn = document.querySelector('.navbar-search-btn');

function navIsActive() {
   header.classList.toggle('active');
   nav.classList.toggle('active');
   navbarMenuBtn.classList.toggle('active');
}

navbarMenuBtn.addEventListener('click', navIsActive);

const searchBarIsActive = () => navbarForm.classList.toggle('active');

navbarSearchBtn.addEventListener('click', searchBarIsActive);
navbarFormCloseBtn.addEventListener('click', searchBarIsActive);








document.addEventListener("DOMContentLoaded", function () {
   console.log("Website Loaded!");
});









jQuery(document).ready(function($) {

	$('a').on('click', function(e) {
		e.preventDefault();
	});

	$('.trigger-sidebar-toggle').on('click', function() {
		$('body').toggleClass('sidebar-is-open');
	});

});



function admin(){
   alert("New Product added!");
}

// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const menuToggle = document.querySelector('.menu-icon');
    const sidebar = document.querySelector('.sidebar');
    
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            menuToggle.classList.toggle('active');
        });
    }

    // Search form handling
    const searchForm = document.querySelector('.navbar-form');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            const searchInput = this.querySelector('input[name="query"]');
            if (!searchInput.value.trim()) {
                e.preventDefault();
                searchInput.focus();
            }
        });
    }

    // Lazy loading images
    const lazyImages = document.querySelectorAll('img[loading="lazy"]');
    if ('loading' in HTMLImageElement.prototype) {
        // Browser supports native lazy loading
        lazyImages.forEach(img => {
            img.src = img.dataset.src;
        });
    } else {
        // Fallback for browsers that don't support lazy loading
        const lazyLoadObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    observer.unobserve(img);
                }
            });
        });

        lazyImages.forEach(img => {
            lazyLoadObserver.observe(img);
        });
    }

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add hover effect to movie cards
    const movieCards = document.querySelectorAll('.movie-card');
    movieCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
            this.style.zIndex = '2';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
            this.style.zIndex = '1';
        });
    });
});




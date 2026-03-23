/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This java script file hepls login and sighup page to slide when link is clicked.
 */

const container = document.querySelector(".container");
const showSignup = document.querySelector("#showSignUp");
const showLogin = document.querySelector("#showLogin");

showSignup.addEventListener("click", () => {
    container.classList.add("signup-mode");
});

showLogin.addEventListener("click", () => {
    container.classList.remove("signup-mode");
});
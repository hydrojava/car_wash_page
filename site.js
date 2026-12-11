const menuToggle = document.querySelector(".menu-toggle");
const siteNav = document.querySelector("#site-nav");

if (menuToggle && siteNav) {
  menuToggle.addEventListener("click", () => {
    const isOpen = menuToggle.getAttribute("aria-expanded") === "true";
    menuToggle.setAttribute("aria-expanded", String(!isOpen));
    menuToggle.querySelector(".sr-only").textContent = isOpen ? "Open navigation" : "Close navigation";
    siteNav.classList.toggle("is-open", !isOpen);
  });

  siteNav.addEventListener("click", (event) => {
    if (event.target.closest("a")) {
      menuToggle.setAttribute("aria-expanded", "false");
      menuToggle.querySelector(".sr-only").textContent = "Open navigation";
      siteNav.classList.remove("is-open");
    }
  });
}

const currentYear = document.querySelector("#current-year");
if (currentYear) currentYear.textContent = String(new Date().getFullYear());

const feedback = document.querySelector("#contact-feedback");
if (feedback) {
  const contactStatus = new URLSearchParams(window.location.search).get("contact");
  if (contactStatus === "sent") {
    feedback.textContent = "Thanks — your message has been sent. We’ll be in touch soon.";
  } else if (contactStatus === "error") {
    feedback.textContent = "Sorry, we couldn’t send that message. Please try WhatsApp or call us instead.";
    feedback.classList.add("is-error");
  }
}

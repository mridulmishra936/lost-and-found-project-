// ====== Typing Animation ======
document.addEventListener("DOMContentLoaded", function() {
  const textElement = document.getElementById("typingText");

  // Array of messages to type out
  const messages = [
    "Welcome to KIT's Official Lost & Found Portal ",
    "Lost something? Don’t worry — post it here ",
    "Found an item? Help someone out by reporting it ❤️",
    "Together, let's make our campus better "
  ];

  let messageIndex = 0;
  let charIndex = 0;
  let isDeleting = false;

  function typeEffect() {
    const currentMessage = messages[messageIndex];
    const displayedText = isDeleting
      ? currentMessage.substring(0, charIndex--)
      : currentMessage.substring(0, charIndex++);

    textElement.textContent = displayedText;

    let typingSpeed = isDeleting ? 50 : 100; // speed of typing/deleting

    if (!isDeleting && charIndex === currentMessage.length) {
      typingSpeed = 1500; // pause before deleting
      isDeleting = true;
    } else if (isDeleting && charIndex === 0) {
      isDeleting = false;
      messageIndex = (messageIndex + 1) % messages.length; // move to next message
      typingSpeed = 500; // small pause before next message
    }

    setTimeout(typeEffect, typingSpeed);
  }

  if (textElement) typeEffect();
});



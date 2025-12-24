document.addEventListener("DOMContentLoaded", () => {
  const root = document.querySelector(".snap-container");
  const sections = Array.from(document.querySelectorAll("section[id]"));
  const navLinks = Array.from(document.querySelectorAll(".nav-link[href^='#']"));

  if (!root || !sections.length) return;

  // Flag to track if scroll animation is in progress
  let isScrollAnimating = false;

  // Function to enable/disable nav links
  function setNavLinksEnabled(enabled) {
    navLinks.forEach(link => {
      if (enabled) {
        link.style.pointerEvents = "auto";
        link.style.opacity = "1";
        link.style.cursor = "pointer";
      } else {
        link.style.pointerEvents = "none";
        link.style.opacity = "0.5";
        link.style.cursor = "not-allowed";
      }
    });
  }

  // Smooth Animator
  function smoothSnapScroll(targetY, duration = 1500) {
    // Prevent multiple scroll animations
    if (isScrollAnimating) return;
    
    isScrollAnimating = true;
    setNavLinksEnabled(false); // Disable nav links during scroll
    
    root.style.scrollSnapType = "none"; // disable snap
    const startY = root.scrollTop;
    const distance = targetY - startY;
    let startTime = null;

    function ease(t) {
      return t < 0.5
        ? 2 * t * t
        : 1 - Math.pow(-2 * t + 2, 2) / 2;
    }

    function animate(time) {
      if (startTime === null) startTime = time;
      const elapsed = time - startTime;
      const progress = Math.min(elapsed / duration, 1);
      root.scrollTop = startY + distance * ease(progress);

      if (elapsed < duration) {
        requestAnimationFrame(animate);
      } else {
        setTimeout(() => {
          root.style.scrollSnapType = "y mandatory"; // enable snap
          isScrollAnimating = false;
          setNavLinksEnabled(true); // Re-enable nav links after scroll completes
        }, 30);
      }
    }

    requestAnimationFrame(animate);
  }

  // Active link updater
  function setActive(id) {
    navLinks.forEach(link =>
      link.classList.toggle("active", link.getAttribute("href") === "#" + id)
    );
  }

  const observer = new IntersectionObserver((entries) => {
    let best = null;
    entries.forEach(e => {
      if (e.isIntersecting) {
        if (!best || e.intersectionRatio > best.intersectionRatio)
          best = e;
      }
    });
    if (best) setActive(best.target.id);
  }, {
    root: root,
    threshold: 0.6
  });

  sections.forEach(s => observer.observe(s));

  // NAV CLICK
  navLinks.forEach(link => {
    link.addEventListener("click", (e) => {
      e.preventDefault();
      
      // Prevent click if scroll animation is in progress
      if (isScrollAnimating) {
        return;
      }
      
      const id = link.getAttribute("href").slice(1);
      const section = document.getElementById(id);
      if (!section) return;
      setActive(id);
      smoothSnapScroll(section.offsetTop, 1000);
    });
  });

  // 🌟 SLOW AUTO-SNAP SCROLLING 🌟
  let isScrolling = false;

  root.addEventListener("wheel", (e) => {
    e.preventDefault(); // block normal scroll
    if (isScrolling || isScrollAnimating) return;
    isScrolling = true;

    const direction = e.deltaY > 0 ? "down" : "up";
    const current = root.scrollTop;

    let nextSection = null;

    if (direction === "down") {
      nextSection = sections.find(sec => sec.offsetTop > current + 10);
    } else {
      const reversed = [...sections].reverse();
      nextSection = reversed.find(sec => sec.offsetTop < current - 10);
    }

    if (nextSection) {
      smoothSnapScroll(nextSection.offsetTop, 1000);
    } else {
      isScrolling = false;
    }

    setTimeout(() => (isScrolling = false), 1700);
  }, { passive: false });

});

/* Gazi Online School - header, footer and home page
   1. Class sliders (home page)
   2. Language switch (Bangla / English)
   3. Lazy course covers with skeleton cards (end of file) */
(function () {
  "use strict";

  /* 1. Class sliders
     Every row glides to the left without stopping and loops without an end,
     however few cards it has. Only the row under the mouse (or keyboard focus,
     or a finger) pauses; the other rows keep moving.
     The arrows still move a row one card at a time. */
  var glideSpeed = 70; // pixels per second
  var hasMouse = window.matchMedia("(hover: hover)").matches;
  var prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var rows = [];

  document.querySelectorAll(".class-section").forEach(function (section) {
    var track = section.querySelector(".class-section__track");
    var previousButton = section.querySelector(".class-section__arrow--previous");
    var nextButton = section.querySelector(".class-section__arrow--next");
    if (!track || !previousButton || !nextButton) return;

    var slides = Array.prototype.slice.call(track.children);
    if (!slides.length) return;

    function addCopy() {
      slides.forEach(function (slide) {
        var copy = slide.cloneNode(true);
        copy.setAttribute("aria-hidden", "true");
        var link = copy.querySelector("a");
        if (link) link.tabIndex = -1;
        track.append(copy);
      });
    }

    // Copies of the cards make the loop seamless. A short row (cards fit on screen)
    // gets extra copies, so there is always one full set more than the screen shows.
    addCopy();
    var loopWidthNow = function () { return track.children[slides.length].offsetLeft - slides[0].offsetLeft; };
    for (var copies = 1; copies < 12 && track.scrollWidth - track.clientWidth < loopWidthNow(); copies++) {
      addCopy();
    }

    // Snapping and smooth scrolling would fight the gliding, so this row turns them off
    track.classList.add("is-gliding");

    var row = {
      section: section,
      track: track,
      position: track.scrollLeft,
      pausedUntil: 0,
      touching: false,
      onScreen: true,
      // Width of one full set of cards: scrolling this far shows the copy, which looks the same
      loopWidth: loopWidthNow,
      slideWidth: function () { return track.children[1].offsetLeft - track.children[0].offsetLeft; }
    };
    rows.push(row);

    function pauseFor(ms) { row.pausedUntil = performance.now() + ms; }

    function moveSlider(direction) {
      var slideWidth = row.slideWidth();
      var loop = row.loopWidth();
      var left = track.scrollLeft;

      // Jump between the two identical copies before reaching an end
      if (direction > 0 && left >= loop) left -= loop;
      if (direction < 0 && left < slideWidth / 2) left += loop;
      track.scrollTo({ left: left, behavior: "instant" });

      var index = direction > 0 ? Math.floor(left / slideWidth + 0.05) : Math.ceil(left / slideWidth - 0.05);
      track.scrollTo({ left: (index + direction) * slideWidth, behavior: "smooth" });
      pauseFor(1200);
    }

    previousButton.addEventListener("click", function () { moveSlider(-1); });
    nextButton.addEventListener("click", function () { moveSlider(1); });

    track.addEventListener("touchstart", function () { row.touching = true; }, { passive: true });
    function touchEnd() { row.touching = false; pauseFor(1500); }
    track.addEventListener("touchend", touchEnd);
    track.addEventListener("touchcancel", touchEnd);
    // Sideways scrolling with a trackpad or mouse wheel
    track.addEventListener("wheel", function () { pauseFor(1500); }, { passive: true });

    if ("IntersectionObserver" in window) {
      new IntersectionObserver(function (entries) {
        row.onScreen = entries[0].isIntersecting;
      }).observe(section);
    }
  });

  if (rows.length && !prefersReducedMotion) {
    var lastTime = performance.now();

    requestAnimationFrame(function glide(now) {
      // Long gaps (a hidden tab) would make the rows jump, so the step is capped
      var seconds = Math.min((now - lastTime) / 1000, 0.1);
      lastTime = now;

      rows.forEach(function (row) {
        // Only this row's cards count: the mouse on its title or arrows does not stop it
        var isPaused = row.touching || now < row.pausedUntil || !row.onScreen ||
          (hasMouse && row.track.matches(":hover")) || row.track.querySelector(":focus-visible");

        if (isPaused) {
          // Carry on from wherever the visitor or an arrow left the row
          row.position = row.track.scrollLeft;
          return;
        }

        var loop = row.loopWidth();
        row.position += glideSpeed * seconds;
        if (row.position >= loop) row.position -= loop;
        row.track.scrollLeft = row.position;
      });

      requestAnimationFrame(glide);
    });
  }

  /* 1b. "Show more" buttons: reveal hidden rows with the same data-more-item name */
  document.querySelectorAll("[data-show-more]").forEach(function (button) {
    var items = document.querySelectorAll('[data-more-item="' + button.dataset.showMore + '"]');
    var label = button.querySelector("span");
    var icon = button.querySelector("i");
    button.addEventListener("click", function () {
      var open = button.classList.toggle("is-open");
      items.forEach(function (item) { item.hidden = !open; });
      if (label) {
        label.textContent = open ? (document.documentElement.lang === "en" ? "Show less" : "কম দেখুন")
                                 : (document.documentElement.lang === "en" ? "Show more" : "আরও দেখুন");
      }
      if (icon) icon.className = "fa-solid " + (open ? "fa-chevron-up" : "fa-chevron-down");
    });
  });

  /* 1b2. Show / hide password */
  document.querySelectorAll("[data-toggle-password]").forEach(function (button) {
    var input = document.getElementById(button.dataset.togglePassword);
    var icon = button.querySelector("i");
    if (!input) return;
    button.addEventListener("click", function () {
      var show = input.type === "password";
      input.type = show ? "text" : "password";
      if (icon) icon.className = show ? "fa-regular fa-eye-slash" : "fa-regular fa-eye";
    });
  });

  /* 1c. Course page tabs: underline the section in view */
  var tabLinks = document.querySelectorAll(".course-tabs a");
  if (tabLinks.length && "IntersectionObserver" in window) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        tabLinks.forEach(function (link) {
          link.classList.toggle("is-active", link.getAttribute("href") === "#" + entry.target.id);
        });
      });
    }, { rootMargin: "-20% 0px -70% 0px" });
    tabLinks.forEach(function (link) {
      var target = document.querySelector(link.getAttribute("href"));
      if (target) observer.observe(target);
    });
  }

  /* 2. Language switch
     Bangla text lives in the Blade views.
     English text lives here, matched by the data-i18n key.
     Text that comes from the database can carry its own English in data-i18n-en. */
  var englishText = {
    menu: "Menu",
    closeMenu: "Close menu",
    login: "Login",
    myCourses: "My Courses",
    cart: "Cart",
    search: "Search",
    heroText: "VI, VII, VIII, IX, X, SSC, HSC, Degree (Pass/Hons), Cadet College admission, admission to the country's top institutions, medical admission, BCS, Teacher Registration (NTRCA), primary teacher recruitment and bank recruitment: to do well in every competitive exam and move one step closer to success, join Gazi Online School today.",
    heroButton: "Explore our courses",
    messageEyebrow: "A message to our students",
    courseDetails: "Course details",
    watchThisClass: "Watch this class",
    allClassesShort: "All classes",
    freeText: "This is a free course.",
    lockedNote: "Enrol in the course to watch the class videos. After enrolling you can watch every class from your dashboard.",
    ctaTitle: "Enrol today to watch every class",
    ctaText: "Routine, materials, instructor and enrolment details, all in one place.",
    messageGreeting: "Dear student,",
    messageIntro: "Good results at every stage of student life, and success in competitive exams, need the right guidance, quality teaching and effective preparation. Are you a student of class six to ten, SSC, HSC or Degree (Pass/Honours)? Or is your goal a place at a Cadet College, admission to one of the country's best institutions, or a respected job? Whatever your goal, Gazi Online School can be the right partner for your preparation.",
    messageCourses: "With our online courses you can prepare for classes six, seven, eight, nine and ten, SSC and HSC, Degree (Pass/Honours), Cadet College admission, medical college admission, admission to the country's renowned institutions, and job exams such as BCS, Teacher Registration (NTRCA), primary teacher recruitment, bank recruitment and other government and private job exams.",
    messageMission: "Our aim is not only to teach, but to help students reach the success they want by building their talent, skills and confidence.",
    messageReminder: "Remember, the right preparation and hard work are among the main keys to success.",
    messageWishes: "Best wishes,",
    messageName: "Gazi Sharif",
    seeAll: "See all",
    subjectHint: "Click on a subject",
    previous: "Previous subjects",
    next: "Next subjects",
    noCourses: "Courses are coming soon.",
    crumbHome: "Home",
    startClass: "Start class",
    watchFree: "Watch free classes",
    enrollNow: "Enroll now",
    lessonHint: "Click on a class",
    free: "Free",
    noLessons: "Classes for this subject are coming soon.",
    otherSubjects: "Other subjects",
    videoSoon: "The video for this class is coming soon.",
    lockedText: "Enroll in the course to watch this class",
    prevClass: "Previous class",
    nextClass: "Next class",
    allClasses: "All classes of this subject",
    enrolledText: "You are enrolled in this course. Watch the class videos in your dashboard.",
    watchInDashboard: "Watch in dashboard",
    enrolled: "Enrolled",
    includesTitle: "What this course includes",
    helpText: "Call to know more about the course",
    teachersTitle: "Course instructor",
    routineTitle: "Class routine",
    thDay: "Day & date",
    thTime: "Time",
    thClass: "Class",
    showMore: "Show more",
    logout: "Log out",
    navDashboard: "Dashboard",
    navCourses: "My courses",
    navOrders: "Orders",
    navProfile: "Profile",
    navPassword: "Change password",
    recentOrders: "Recent orders",
    orderHelp: "Once your payment is verified the order becomes \"Confirmed\" and every class of the course opens.",
    fieldAddress: "Address (optional)",
    saveProfile: "Save",
    curriculumSoon: "Classes for this course will be added soon.",
    backToCourses: "Back to my courses",
    watchClasses: "Watch classes",
    statEnrolled: "Enrolled courses",
    statPending: "Payment being verified",
    statOrders: "Total orders",
    myCoursesTitle: "My courses",
    noCoursesYet: "You haven't enrolled in any course yet. Pick a subject and enrol today.",
    browseSubjects: "Browse subjects",
    ordersTitle: "Order history",
    noOrders: "You haven't placed any orders yet.",
    thOrder: "Order",
    thCourses: "Courses",
    thTotal: "Total",
    thStatus: "Status",
    passwordTitle: "Change password",
    pwCurrent: "Current password",
    pwNew: "New password",
    pwConfirm: "Confirm new password",
    pwSave: "Change password",
    register: "Register",
    loginId: "Mobile number or email",
    password: "Password",
    remember: "Keep me logged in",
    noAccount: "No account yet?",
    registerNow: "Register now",
    forgotText: "Forgot your password? Contact us and we'll help you.",
    fixErrors: "Please fix the details below and try again.",
    fullName: "Full name",
    mobile: "Mobile number",
    email: "Email",
    pwHint: "At least 6 characters",
    createAccount: "Create account",
    haveAccount: "Already have an account?",
    loginNow: "Log in",
    showLess: "Show less",
    materialsTitle: "Course materials",
    curriculumTitle: "Course content",
    learnTitle: "What you will learn",
    audienceTitle: "Who this course is for",
    detailsTitle: "Course details",
    certificateTitle: "Certificate",
    faqTitle: "Frequently asked questions",
    footerText: "Download our mobile app",
    footerMenu: "Menu",
    footerClasses: "Classes",
    footerCourses: "Courses",
    allCourses: "All Courses",
    freeCourses: "Free Courses",
    myCart: "My Cart",
    footerContact: "Contact Us",
    footerPhone: "Mobile number",
    footerEmail: "Email",
    footerPrivacy: "Privacy Policy",
    footerTerms: "Terms",
    footerRefund: "Refund Policy"
  };

  var languageButtons = document.querySelectorAll(".language-switch__button");
  if (!languageButtons.length) return;

  var textElements = document.querySelectorAll("[data-i18n]");
  var labelElements = document.querySelectorAll("[data-i18n-label]");

  // Keep the original Bangla text so we can switch back to it
  textElements.forEach(function (element) { element.dataset.bangla = element.textContent; });
  labelElements.forEach(function (element) { element.dataset.banglaLabel = element.getAttribute("aria-label"); });

  function english(key, element) {
    return element.dataset.i18nEn || englishText[key];
  }

  function setLanguage(language) {
    var isEnglish = language === "en";
    document.documentElement.lang = language;

    textElements.forEach(function (element) {
      var text = isEnglish ? english(element.dataset.i18n, element) : element.dataset.bangla;
      if (text) element.textContent = text;
    });

    labelElements.forEach(function (element) {
      var label = isEnglish ? englishText[element.dataset.i18nLabel] : element.dataset.banglaLabel;
      if (!label) return;
      element.setAttribute("aria-label", label);
      if (element.hasAttribute("placeholder")) element.setAttribute("placeholder", label);
    });

    languageButtons.forEach(function (button) {
      var isActive = button.dataset.language === language;
      button.classList.toggle("is-active", isActive);
      button.setAttribute("aria-pressed", isActive);
    });

    try { localStorage.setItem("gos-language", language); } catch (e) {}
  }

  languageButtons.forEach(function (button) {
    button.addEventListener("click", function () { setLanguage(button.dataset.language); });
  });

  var saved = null;
  try { saved = localStorage.getItem("gos-language"); } catch (e) {}
  if (saved === "en") setLanguage("en");
})();

/* 3. Lazy course covers with skeleton cards
   Cards start as grey shimmering skeletons (class "is-skeleton") and their cover has no src yet.
   An IntersectionObserver watches every card row ([data-lazy-group]) and single covers:
   about 400px before a row reaches the screen, all its covers start downloading;
   each card turns into the real card as soon as its own cover has arrived.
   Runs after the sliders above, so the copied slides are covered too. */
(function () {
  "use strict";

  function reveal(img) {
    img.classList.add("is-loaded");
    var card = img.closest(".is-skeleton");
    if (card) card.classList.remove("is-skeleton");
  }

  function load(img) {
    var src = img.getAttribute("data-src");
    if (!src) return;
    img.removeAttribute("data-src");
    img.addEventListener("load", function () { reveal(img); }, { once: true });
    img.addEventListener("error", function () { reveal(img); }, { once: true });
    img.src = src;
    if (img.complete && img.naturalWidth) reveal(img); // already in the browser cache
  }

  function loadAll(root) {
    root.querySelectorAll("img.gos-lazy[data-src]").forEach(load);
  }

  if (!("IntersectionObserver" in window)) {
    loadAll(document);
    return;
  }

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      observer.unobserve(entry.target);
      if (entry.target.tagName === "IMG") { load(entry.target); } else { loadAll(entry.target); }
    });
  }, { rootMargin: "400px 0px" });

  document.querySelectorAll("[data-lazy-group]").forEach(function (group) { observer.observe(group); });
  document.querySelectorAll("img.gos-lazy[data-src]").forEach(function (img) {
    if (!img.closest("[data-lazy-group]")) observer.observe(img);
  });

  // For content added later (for example by a script): GOSLazy.observe(element)
  window.GOSLazy = { observe: function (element) { observer.observe(element); }, loadAll: loadAll };
})();

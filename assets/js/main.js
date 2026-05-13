// gsap, ScrollTrigger, SplitText, CustomEase are globals from PHP-enqueued vendor scripts

import { splitText }                from "./partials/split-text.js";
import { initializeMobileMenu }     from "./partials/mobile-nav.js";
import { initializeCustomSlider }   from "./partials/custom-slider.js";
import { initializeSingleSlider }   from "./partials/single-slider.js";
import { initializeButtonAnimations } from "./partials/button-animation.js";
import { initializeTypewriterEffect } from "./partials/typewriter-effect.js";
import { initializeToggleGallery }  from "./partials/toggle-gallery.js";
import { initializeComparisonTable } from "./partials/table-comparison.js";
import { initializeVideoPlayer }    from "./partials/video-player.js";
import { initializeShareToSocial }  from "./partials/share-to-social.js";
import { initializeTooltip }        from "./partials/tooltip.js";
import { initializeAccordion }      from "./partials/accordion-style.js";
import { initAccordion }            from "./partials/init-accordion.js";
import { showTeamMembers }          from "./partials/our-team.js";
import { initLetsTalkCounters }     from "./partials/counters.js";
import { headerAnimations }         from "./partials/header.js";
import { initializeStickyBox }      from "./partials/theme-customizer.js";
import { initTestimonialSlider }    from "./partials/testimonial-slider.js";
import { initMouseHoverAnimation }  from "./partials/mouse-hover-animation.js";
import { initReportSwiper }         from "./partials/report-swiper.js";
import { initBackToTop }            from "./partials/back-to-top.js";

gsap.registerPlugin(SplitText, ScrollTrigger, CustomEase);
CustomEase.create("osmo-ease", "0.625, 0.05, 0, 1");

document.addEventListener("DOMContentLoaded", () => {
    // splitText waits for fonts internally; refresh ScrollTrigger after so
    // scroll trigger positions are based on final post-split element heights
    splitText(document.body).then(() => ScrollTrigger.refresh());

    initializeMobileMenu();
    initializeCustomSlider();
    initializeSingleSlider();
    initializeButtonAnimations();
    initializeTypewriterEffect();
    initializeToggleGallery();
    initializeComparisonTable();
    initializeVideoPlayer();
    initializeTooltip();
    initializeAccordion();
    initAccordion();
    showTeamMembers();
    headerAnimations();
    initializeStickyBox();
    initLetsTalkCounters();
    initializeShareToSocial();
    initTestimonialSlider();
    initMouseHoverAnimation();
    initReportSwiper();
    initBackToTop();

    // Language switcher
    document.querySelectorAll(".lang-switcher").forEach((switcher) => {
        const toggle   = switcher.querySelector(".lang-switcher__toggle");
        const dropdown = switcher.querySelector(".lang-switcher__dropdown");
        if (!toggle || !dropdown) return;

        toggle.addEventListener("click", () => {
            const isOpen = dropdown.classList.toggle("open");
            toggle.setAttribute("aria-expanded", isOpen);
        });
    });

    document.addEventListener("click", (e) => {
        if (!e.target.closest(".lang-switcher")) {
            document.querySelectorAll(".lang-switcher__dropdown").forEach(d => d.classList.remove("open"));
            document.querySelectorAll(".lang-switcher__toggle").forEach(t => t.setAttribute("aria-expanded", "false"));
        }
    });
});

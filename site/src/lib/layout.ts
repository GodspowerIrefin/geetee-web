/**
 * The site shell: head, chrome, header, footer.
 *
 * Ported from resources/views/layouts/app.blade.php plus partials/header and
 * partials/footer, keeping the same markup and CSS class names so the existing
 * stylesheets in public/assets apply unchanged.
 */

import type { Content, Service } from "./content.js";
import { esc, list, raw } from "./html.js";

export interface PageMeta {
  /** Document title. The site name is appended. */
  title: string;
  /** Meta description. */
  description?: string;
  /** Site-root-relative URL of this page, e.g. "/services/". */
  url: string;
  /** Extra markup for the end of <head>. */
  head?: string;
  /** Extra markup before </body>. */
  scripts?: string;
}

const SOCIAL_ICONS: Record<string, string> = {
  facebook_url:
    '<svg width="9" height="16" viewBox="0 0 9 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.403 9.03129C2.34293 9.03129 1.02128 9.03129 0.420526 9.03129C0.100125 9.03129 0 8.91114 0 8.61076C0 7.80976 0 6.98874 0 6.18773C0 5.86733 0.12015 5.76721 0.420526 5.76721H2.403C2.403 5.70713 2.403 4.54568 2.403 4.00501C2.403 3.20401 2.54318 2.44305 2.94368 1.74218C3.3642 1.02128 3.96496 0.540676 4.72591 0.260325C5.22653 0.0801 5.72716 0 6.26783 0H8.23029C8.51064 0 8.63079 0.12015 8.63079 0.400501V2.68335C8.63079 2.9637 8.51064 3.08385 8.23029 3.08385C7.68961 3.08385 7.14894 3.08385 6.60826 3.10388C6.06758 3.10388 5.78723 3.36421 5.78723 3.92491C5.76721 4.52566 5.78723 5.10638 5.78723 5.72716H8.11014C8.43054 5.72716 8.55069 5.84731 8.55069 6.16771V8.59074C8.55069 8.91114 8.45056 9.01126 8.11014 9.01126C7.38924 9.01126 5.84731 9.01126 5.78723 9.01126V15.5394C5.78723 15.8798 5.68711 16 5.32666 16C4.48561 16 3.66458 16 2.82353 16C2.52315 16 2.403 15.8799 2.403 15.5795C2.403 13.4768 2.403 9.09136 2.403 9.03129Z" fill="currentColor"/></svg>',
  twitter_url:
    '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.60319 6.77491L15.4315 0H14.0504L8.98966 5.88256L4.94769 0H0.285767L6.39801 8.89547L0.285767 16H1.66696L7.01119 9.78782L11.2798 16H15.9417L9.60285 6.77491H9.60319ZM7.71145 8.97384L7.09216 8.08805L2.16463 1.03974H4.28606L8.26263 6.72795L8.88193 7.61374L14.051 15.0075H11.9296L7.71145 8.97418V8.97384Z" fill="currentColor"/></svg>',
  linkedin_url:
    '<svg width="19" height="16" viewBox="0 0 19 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.743794 5.331C0.743794 5.331 2.28009 4.12018 2.79238 4.72531C3.3041 5.331 5.25871 12.64 5.91139 13.9878C6.48098 15.1705 8.05166 16.7332 9.77419 15.6169C11.4956 14.5006 17.2213 9.61269 18.2459 3.84055C19.2699 -1.92988 11.3563 -0.721354 10.518 4.30642C12.613 3.04862 13.7315 4.81699 12.6594 6.82031C11.589 8.82133 10.6108 10.1261 10.0997 10.1261C9.58853 10.1261 9.19543 8.78695 8.60979 6.44669C8.00524 4.02735 8.00811 -0.330546 5.49193 0.163406C3.11843 0.62928 0 4.35341 0 4.35341L0.743794 5.331Z" fill="currentColor"/></svg>',
  instagram_url:
    '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.1428 1H5.14282C2.93368 1 1.14282 2.79086 1.14282 5V13C1.14282 15.2091 2.93368 17 5.14282 17H13.1428C15.352 17 17.1428 15.2091 17.1428 13V5C17.1428 2.79086 15.352 1 13.1428 1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.3431 8.49624C12.4418 9.16204 12.3281 9.84201 12.0181 10.4395C11.7081 11.0369 11.2176 11.5214 10.6164 11.824C10.0151 12.1266 9.33381 12.2319 8.66928 12.125C8.00475 12.0181 7.39086 11.7043 6.91492 11.2284C6.43899 10.7524 6.12524 10.1385 6.01831 9.47401C5.91137 8.80948 6.0167 8.12816 6.31931 7.52694C6.62192 6.92572 7.1064 6.43523 7.70384 6.12523C8.30128 5.81523 8.98126 5.70151 9.64705 5.80024C10.3262 5.90095 10.9549 6.21741 11.4404 6.70289C11.9259 7.18836 12.2423 7.8171 12.3431 8.49624Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M13.5424 4.60059H13.5504" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
  youtube_url:
    '<svg width="18" height="13" viewBox="0 0 18 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.1 2.02A2.21 2.21 0 0 0 15.55.46C14.18.09 8.99.09 8.99.09s-5.19 0-6.56.37A2.21 2.21 0 0 0 .88 2.02C.51 3.39.51 6.25.51 6.25s0 2.86.37 4.23c.2.76.8 1.36 1.55 1.56 1.37.37 6.56.37 6.56.37s5.19 0 6.56-.37a2.21 2.21 0 0 0 1.55-1.56c.37-1.37.37-4.23.37-4.23s0-2.86-.37-4.23ZM7.33 9.14V3.36l4.33 2.89-4.33 2.89Z" fill="currentColor"/></svg>',
};

const MAP_ICON =
  '<svg width="15" height="17" viewBox="0 0 15 17" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-2 flex-shrink-0"><path d="M13.2727 7.13636C13.2727 11.9091 7.13636 16 7.13636 16C7.13636 16 1 11.9091 1 7.13636C1 5.5089 1.64651 3.94809 2.7973 2.7973C3.94809 1.64651 5.5089 1 7.13636 1C8.76383 1 10.3246 1.64651 11.4754 2.7973C12.6262 3.94809 13.2727 5.5089 13.2727 7.13636Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.13629 9.18243C8.26596 9.18243 9.18174 8.26665 9.18174 7.13698C9.18174 6.00731 8.26596 5.09152 7.13629 5.09152C6.00662 5.09152 5.09084 6.00731 5.09084 7.13698C5.09084 8.26665 6.00662 9.18243 7.13629 9.18243Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';

const MAIL_ICON =
  '<svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-2 flex-shrink-0"><path d="M2.5 1H14.5C15.325 1 16 1.675 16 2.5V11.5C16 12.325 15.325 13 14.5 13H2.5C1.675 13 1 12.325 1 11.5V2.5C1 1.675 1.675 1 2.5 1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 2.5L8.5 7.75L1 2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';

const PHONE_ICON =
  '<svg class="tp-text-theme-secondary flex-shrink-0" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.24434 7.95965C1.58072 6.80251 1.26029 5.85764 1.06709 4.89985C0.781336 3.4833 1.43527 2.09956 2.51857 1.21663C2.97641 0.843468 3.50126 0.970963 3.772 1.45668L4.38323 2.55324C4.8677 3.4224 5.10994 3.85698 5.06189 4.31771C5.01385 4.77845 4.68716 5.1537 4.03378 5.9042L2.24434 7.95965ZM2.24434 7.95965C3.58755 10.3018 5.69549 12.4109 8.04035 13.7557M8.04035 13.7557C9.19749 14.4193 10.1424 14.7397 11.1002 14.9329C12.5167 15.2187 13.9004 14.5647 14.7834 13.4814C15.1565 13.0236 15.029 12.4987 14.5433 12.228L13.4468 11.6168C12.5776 11.1323 12.143 10.8901 11.6823 10.9381C11.2215 10.9862 10.8463 11.3128 10.0958 11.9662L8.04035 13.7557Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9.40002 4.3823C10.3963 4.80537 11.1947 5.60374 11.6178 6.6M9.85784 1C12.3339 1.71453 14.2854 3.66597 15 6.14194" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>';

const STYLESHEETS = [
  "bootstrap.css",
  "animate.css",
  "swiper-bundle.css",
  "slick.css",
  "magnific-popup.css",
  "font-awesome-pro.css",
  "spacing.css",
  "main.css",
  "custom.css",
  "nice-select.css",
  "custom-animation.css",
  // slider-container.css and responsive-behavior.css exist but are empty.
  "blog-pagination.css",
  "nested-submenu-fix.css",
];

const SCRIPTS = [
  "bootstrap-bundle.js",
  "swiper-bundle.js",
  "magnific-popup.js",
  "nice-select.js",
  "purecounter.js",
  "wow.js",
  "isotope-pkgd.js",
  "imagesloaded-pkgd.js",
  "jarallax.js",
  "parallax.js",
  "parallax-scrool.js",
  "slider-init.js",
  "main.js",
];

/** Groups services under their category for the navigation menu. */
function serviceMenu(content: Content): string {
  const { services, serviceCategories } = content;
  const uncategorised = services.filter(
    (s) => !s.categoryId || !serviceCategories.some((c) => c.id === s.categoryId),
  );

  const categorised = serviceCategories
    .map((category) => {
      const own = services.filter((s) => s.categoryId === category.id);
      if (own.length === 0) return "";
      return `<li class="has-dropdown">
   <a href="/services/">${esc(category.name)}</a>
   <ul class="tp-submenu submenu">
      ${own.map((s) => `<li><a href="/services/${esc(s.slug)}/">${esc(s.title)}</a></li>`).join("\n      ")}
   </ul>
</li>`;
    })
    .filter(Boolean);

  const loose = uncategorised.map(
    (s) => `<li><a href="/services/${esc(s.slug)}/">${esc(s.title)}</a></li>`,
  );

  return [...categorised, ...loose].join("\n");
}

function header(content: Content, current: string): string {
  const s = content.settings;
  const address = s.get("contact_address");
  const email = s.get("contact_email");
  const phone = s.get("contact_phone");
  const siteName = s.get("site_name", "Geetee Management Services");
  const ctaText = s.get("header_cta_text", "Book Consultation");
  const ctaUrl = s.get(
    "header_cta_url",
    "https://calendly.com/geeteemanagement/30min",
  );

  const isCurrent = (href: string) =>
    current === href ? ' aria-current="page"' : "";

  const menu = `
<li><a href="/"${isCurrent("/")}>Home</a></li>
<li class="has-dropdown">
   <a href="/about/"${isCurrent("/about/")}>About Us</a>
   <ul class="tp-submenu submenu">
      <li><a href="/about/#brief">Brief About Us</a></li>
      <li><a href="/about/#team">Meet The Team</a></li>
      <li><a href="/#reviews">Reviews</a></li>
      <li><a href="/about/certifications/">Certifications</a></li>
   </ul>
</li>
<li class="has-dropdown">
   <a href="/services/"${isCurrent("/services/")}>Services</a>
   <ul class="tp-submenu submenu">
      <li><a href="/services/">All Services</a></li>
      ${serviceMenu(content)}
      <li><a href="/contact/">Get a Quote</a></li>
   </ul>
</li>
<li><a href="/portfolio/"${isCurrent("/portfolio/")}>Portfolio</a></li>
<li class="has-dropdown">
   <a href="/blog/"${isCurrent("/blog/")}>Resources</a>
   <ul class="tp-submenu submenu">
      <li><a href="/blog/">Blog</a></li>
      <li><a href="/faqs/">FAQs</a></li>
      <li><a href="/events/">Events</a></li>
   </ul>
</li>
<li><a href="/contact/"${isCurrent("/contact/")}>Contact</a></li>`;

  return `<header>
   <div class="tp-header-area tp-header-2-wrap">
      <div class="tp-header-3-top tp-header-4-top tp-bg-theme-primary d-none d-lg-block">
         <div class="container-fluid container-1690">
            <div class="row">
               <div class="col-lg-7">
                  <div class="tp-header-top-info">
                     <ul class="d-flex flex-wrap">
                        ${
                          address
                            ? `<li class="mb-2 mb-lg-0">
                           <a href="https://www.google.com/maps/search/${encodeURIComponent(address)}" target="_blank" rel="noopener" class="d-flex align-items-center">
                              ${MAP_ICON}<span class="text-truncate">${esc(address)}</span>
                           </a>
                        </li>
                        <li class="d-none d-xl-block"><span class="tp-border"></span></li>`
                            : ""
                        }
                        ${
                          email
                            ? `<li class="mb-2 mb-lg-0">
                           <a href="mailto:${esc(email)}" class="d-flex align-items-center">
                              ${MAIL_ICON}<span class="text-truncate">${esc(email)}</span>
                           </a>
                        </li>`
                            : ""
                        }
                     </ul>
                  </div>
               </div>
               <div class="col-lg-5">
                  <div class="tp-header-top-right d-flex align-items-center justify-content-end">
                     ${
                       phone
                         ? `<div class="tp-header-top-call">
                        <a href="tel:${esc(phone)}" class="tp-text-common-white hover-text-secondary d-flex gap-2 align-items-center">
                           ${PHONE_ICON}<span class="text-nowrap">${esc(phone)}</span>
                        </a>
                     </div>`
                         : ""
                     }
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div id="header-sticky" class="tp-header-2-main tp-header-lg-space p-relative">
         <div class="container-1690">
            <div class="row align-items-center">
               <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-8">
                  <div class="tp-header-logo">
                     <a href="/"><img src="/assets/img/logo/logo-black.png" alt="${esc(siteName)}" class="img-fluid"></a>
                  </div>
               </div>
               <div class="col-xl-10 col-lg-9 col-md-8 col-sm-6 col-4">
                  <div class="tp-header-2-right d-flex align-items-center justify-content-end justify-content-xxl-between">
                     <div class="tp-main-menu d-none d-xl-block">
                        <nav class="tp-mobile-menu-active" aria-label="Primary">
                           <ul>${menu}</ul>
                        </nav>
                     </div>
                     <div class="tp-header-contact d-flex align-items-center justify-content-end">
                        <div class="tp-header-search d-none d-sm-block">
                           <button class="tp-search-click" aria-label="Open search">
                              <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.11118 15.2224C12.0386 15.2224 15.2224 12.0386 15.2224 8.11118C15.2224 4.18378 12.0386 1 8.11118 1C4.18378 1 1 4.18378 1 8.11118C1 12.0386 4.18378 15.2224 8.11118 15.2224Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M17.0005 17L13.1338 13.1333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                           </button>
                        </div>
                        <div class="tp-header-btn ml-30 d-none d-lg-block">
                           <a href="${esc(ctaUrl)}" target="_blank" rel="noopener" class="tp-btn-lg d-inline-block lh-0 tp-round-15 fs-16 tp-bg-theme-secondary ls-0 tp-btn-switch-animation tp-text-common-white fw-500 me-2">
                              <span class="d-flex align-items-center justify-content-center">
                                 <span class="btn-text">${esc(ctaText)}</span>
                                 <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                 <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                              </span>
                           </a>
                        </div>
                        <div class="tp-header-sidebar-menu ml-10 d-xl-none">
                           <button class="tp-menu-bar tp-header-sidebar-btn border-full-1 rounded-circle lh-1" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Open menu">
                              <svg width="20" height="16" viewBox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="20" height="2" fill="currentColor"/><rect y="7" width="20" height="2" fill="currentColor"/><rect y="14" width="20" height="2" fill="currentColor"/></svg>
                           </button>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
      <div class="offcanvas-header">
         <h5 class="offcanvas-title" id="mobileMenuLabel">${esc(siteName)}</h5>
         <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
         <div class="mobile-contact-info mb-4 pb-4 border-bottom">
            ${phone ? `<div class="mb-3"><a href="tel:${esc(phone)}" class="d-flex align-items-center text-decoration-none">${PHONE_ICON}<span class="ms-2">${esc(phone)}</span></a></div>` : ""}
            ${email ? `<div class="mb-3"><a href="mailto:${esc(email)}" class="d-flex align-items-center text-decoration-none">${MAIL_ICON}<span>${esc(email)}</span></a></div>` : ""}
         </div>
         <nav class="mobile-nav" aria-label="Mobile">
            <ul class="list-unstyled">
               <li class="mb-3"><a href="/" class="text-decoration-none fs-5">Home</a></li>
               <li class="mb-3"><a href="/about/" class="text-decoration-none fs-5">About Us</a></li>
               <li class="mb-3"><a href="/services/" class="text-decoration-none fs-5">Services</a></li>
               <li class="mb-3"><a href="/portfolio/" class="text-decoration-none fs-5">Portfolio</a></li>
               <li class="mb-3"><a href="/blog/" class="text-decoration-none fs-5">Blog</a></li>
               <li class="mb-3"><a href="/faqs/" class="text-decoration-none fs-5">FAQs</a></li>
               <li class="mb-3"><a href="/events/" class="text-decoration-none fs-5">Events</a></li>
               <li class="mb-3"><a href="/contact/" class="text-decoration-none fs-5">Contact</a></li>
            </ul>
         </nav>
         <div class="mt-4 pt-4 border-top">
            <a href="${esc(ctaUrl)}" target="_blank" rel="noopener" class="btn btn-primary w-100 py-3">${esc(ctaText)}</a>
         </div>
      </div>
   </div>
</header>`;
}

function footer(content: Content): string {
  const s = content.settings;
  const siteName = s.get("site_name", "Geetee Management Services");
  const blurb = s.get(
    "about_description_content",
    "Thank you for checking Geetee Management Services, your trusted partner in tax and essential administrative solutions.",
  );

  const socials = Object.entries(SOCIAL_ICONS)
    .map(([key, icon]) => {
      const url = s.get(key);
      if (!url) return "";
      const network = key.replace("_url", "");
      return `<li><a href="${esc(url)}" target="_blank" rel="noopener" aria-label="${esc(network)}">${icon}</a></li>`;
    })
    .filter(Boolean)
    .join("\n");

  const footerServices = content.services.slice(0, 5);

  return `<footer>
 <div class="tp-footer-area bg-position pt-100 pb-40 tp-bg-theme-primary">
    <div class="tp-footer-3-top pb-15">
       <div class="container">
          <div class="row">
             <div class="col-lg-7 mb-30">
                <div class="tp-footer-3-top-content">
                   <div class="tp-benifits-form-content d-flex align-items-center">
                      <span class="tp-icon d-inline-block tp-bg-common-white tp-round-24 mr-15">
                         <svg width="22" height="24" viewBox="0 0 22 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5474 24C11.9861 24 13.225 23.131 13.7686 21.8906H7.32617C7.86978 23.131 9.10873 24 10.5474 24Z" fill="#1f098b"/><path d="M17.8126 11.6185V10.0781C17.8126 6.80522 15.637 4.0312 12.6563 3.12516V2.10938C12.6563 0.946266 11.71 0 10.5469 0C9.38382 0 8.43755 0.946266 8.43755 2.10938V3.12516C5.45677 4.0312 3.2813 6.80517 3.2813 10.0781V11.6185C3.2813 14.4935 2.18546 17.2195 0.195664 19.2946C0.00066416 19.4979 -0.0541328 19.798 0.0563985 20.0571C0.16693 20.3162 0.421461 20.4844 0.70318 20.4844H20.3907C20.6724 20.4844 20.9269 20.3162 21.0374 20.0571C21.1479 19.798 21.0931 19.4979 20.8982 19.2946C18.9084 17.2195 17.8126 14.4934 17.8126 11.6185Z" fill="#1f098b"/></svg>
                      </span>
                      <div class="tp-footer-3-title">
                         <h3 class="fw-500 fs-30 fs-xs-22 tp-text-common-white mb-5">Sign up to our newsletter</h3>
                         <p class="mb-0 tp-text-grey-3">Subscribe to our newsletter for more consulting update!</p>
                      </div>
                   </div>
                </div>
             </div>
             <div class="col-lg-5">
                <div class="tp-footer-3-form ml-80 mb-30">
                   <div id="newsletter-messages" class="mb-3" role="status" aria-live="polite"></div>
                   <form id="newsletter-form" class="p-relative" data-inert-form="newsletter">
                      <label class="visually-hidden" for="newsletter-email">Email address</label>
                      <input id="newsletter-email" class="tp-footer-input" type="email" name="email" placeholder="Your email address" required>
                      <button type="submit" class="footer-3-btn tp-round-2 tp-text-common-white tp-bg-theme-primary d-inline-block" aria-label="Subscribe">
                         <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 7H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7 1L13 7L7 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                      </button>
                   </form>
                </div>
             </div>
          </div>
       </div>
    </div>
    <div class="pt-80">
       <div class="container">
          <div class="row">
             <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="tp-footer-widget tp-footer-3-widget mb-40 mr-10">
                   <div class="tp-text-grey-3 mb-30">${raw(blurb)}</div>
                   ${socials ? `<div class="tp-footer-bottom-social mb-20"><ul class="d-flex align-items-center">${socials}</ul></div>` : ""}
                </div>
             </div>
             <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="tp-footer-widget ml-70 mb-40">
                   <h5 class="fw-500 fs-24 tp-text-common-white mb-25">Useful links</h5>
                   <div class="tp-footer-menu">
                      <ul>
                         <li><a href="/about/" class="tp-text-grey-3">About Us</a></li>
                         <li><a href="/services/" class="tp-text-grey-3">Services</a></li>
                         <li><a href="/portfolio/" class="tp-text-grey-3">Portfolio</a></li>
                         <li><a href="/blog/" class="tp-text-grey-3">Resources</a></li>
                         <li><a href="/contact/" class="tp-text-grey-3">Contact</a></li>
                      </ul>
                   </div>
                </div>
             </div>
             <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="tp-footer-widget mb-40">
                   <h5 class="fw-500 fs-24 tp-text-common-white mb-25">Our Services</h5>
                   <div class="tp-footer-menu">
                      <ul>
                         ${list(
                           footerServices,
                           (s2: Service) =>
                             `<li><a href="/services/${esc(s2.slug)}/" class="tp-text-grey-3">${esc(s2.title)}</a></li>`,
                           '<li><a href="/services/" class="tp-text-grey-3">All Services</a></li>',
                         )}
                      </ul>
                   </div>
                </div>
             </div>
             <div class="col-lg-2 col-md-6 col-sm-6">
                <div class="tp-footer-widget tp-footer-meinus mb-40">
                   <h5 class="fw-500 fs-24 tp-text-common-white mb-25">Legality</h5>
                   <div class="tp-footer-menu">
                      <ul>
                         <li><a href="/privacy/" class="tp-text-grey-3">Privacy policy</a></li>
                         <li><a href="/terms/" class="tp-text-grey-3">Terms and condition</a></li>
                         <li><a href="/cookies/" class="tp-text-grey-3">Cookie policy</a></li>
                         <li><a href="/disclaimer/" class="tp-text-grey-3">Disclaimer</a></li>
                      </ul>
                   </div>
                </div>
             </div>
          </div>
       </div>
    </div>
    <div class="tp-footer-bottom pt-35">
       <div class="container">
          <div class="tp-footer-3-bottom">
             <div class="row">
                <div class="col-12">
                   <div class="tp-footer-bottom-copyright text-center">
                      <p class="tp-text-border-3 mb-0 lh-22">© <span id="year"></span> <a href="/" class="tp-text-common-white">${esc(siteName)}. All Rights Reserved</a></p>
                   </div>
                </div>
             </div>
          </div>
       </div>
    </div>
 </div>
</footer>`;
}

/** Shared call-to-action band, ported from partials/cta.blade.php. */
export function cta(content: Content): string {
  const s = content.settings;
  const phone = s.get("contact_phone");
  return `<div class="tp-cta-area tp-bg-theme-primary pt-80 pb-80">
   <div class="container">
      <div class="row align-items-center">
         <div class="col-lg-8">
            <h2 class="tp-text-common-white fs-40 fs-xs-26 fw-500 mb-15">Ready to get started?</h2>
            <p class="tp-text-grey-3 mb-0">Book a consultation and let's talk about what you need.</p>
         </div>
         <div class="col-lg-4 text-lg-end mt-30 mt-lg-0">
            <a href="/contact/" class="tp-btn-lg d-inline-block tp-round-15 fs-16 tp-bg-theme-secondary tp-text-common-white fw-500">Contact us</a>
            ${phone ? `<a href="tel:${esc(phone)}" class="d-block mt-15 tp-text-common-white">${esc(phone)}</a>` : ""}
         </div>
      </div>
   </div>
</div>`;
}

/** Standard page banner used by every page except the home page. */
export function banner(title: string, crumbs: { label: string; href?: string }[]): string {
  const trail = crumbs
    .map((c) =>
      c.href
        ? `<li><a href="${esc(c.href)}">${esc(c.label)}</a></li>`
        : `<li><span>${esc(c.label)}</span></li>`,
    )
    .join("\n               ");

  return `<div class="tp-breadcrumb-area tp-bg-theme-primary pt-120 pb-120">
   <div class="container">
      <div class="row">
         <div class="col-12">
            <div class="tp-breadcrumb-content text-center">
               <h1 class="tp-text-common-white fs-48 fs-xs-30 fw-500 mb-15">${esc(title)}</h1>
               <nav aria-label="Breadcrumb">
                  <ul class="tp-breadcrumb-list d-flex justify-content-center gap-2 list-unstyled mb-0 tp-text-grey-3">
               ${trail}
                  </ul>
               </nav>
            </div>
         </div>
      </div>
   </div>
</div>`;
}

/** Wraps page content in the full document shell. */
export function page(meta: PageMeta, content: Content, body: string): string {
  const s = content.settings;
  const siteName = s.get("site_name", "Geetee Management Services");
  const tagline = s.get("site_tagline", "Tax & Immigration Consulting Firm");
  const description = meta.description || s.get("site_description", tagline);
  const keywords = s.get("seo_keywords");

  const primary = s.get("theme_primary_color", "#1f098b");
  const secondary = s.get("theme_secondary_color", "#e81313");
  const accent = s.get("theme_accent_color", "#28a745");
  const text = s.get("theme_text_color", "#000000");
  const background = s.get("theme_background_color", "#ffffff");
  const font = s.get("theme_font_family", "Poppins");

  const title = meta.title ? `${meta.title} — ${siteName}` : `${siteName} — ${tagline}`;

  const structuredData = {
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    name: siteName,
    description: s.get("site_description", tagline),
    url: "/",
    logo: "/assets/img/logo/logo-black.png",
    telephone: s.get("contact_phone"),
    email: s.get("contact_email"),
    address: {
      "@type": "PostalAddress",
      streetAddress: s.get("contact_address"),
      addressLocality: "Windsor Mill",
      addressRegion: "MD",
      postalCode: "21244",
      addressCountry: "US",
    },
    openingHours: ["Mo-Fr 09:00-18:00"],
    priceRange: "$$",
  };

  return `<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">

   <title>${esc(title)}</title>
   <meta name="description" content="${esc(description)}">
   ${keywords ? `<meta name="keywords" content="${esc(keywords)}">` : ""}
   <meta name="author" content="${esc(siteName)}">
   <meta name="robots" content="index, follow">

   <meta property="og:title" content="${esc(title)}">
   <meta property="og:description" content="${esc(description)}">
   <meta property="og:image" content="/assets/img/logo/logo-black.png">
   <meta property="og:url" content="${esc(meta.url)}">
   <meta property="og:type" content="website">
   <meta property="og:site_name" content="${esc(siteName)}">

   <meta name="twitter:card" content="summary_large_image">
   <meta name="twitter:title" content="${esc(title)}">
   <meta name="twitter:description" content="${esc(description)}">
   <meta name="twitter:image" content="/assets/img/logo/logo-black.png">

   <link rel="shortcut icon" type="image/x-icon" href="/assets/img/logo/favicon.png">

   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

${STYLESHEETS.map((f) => `   <link href="/assets/css/${f}" rel="stylesheet">`).join("\n")}

   <script type="application/ld+json">${JSON.stringify(structuredData)}</script>

   <style>
      :root {
         --primary-color: ${primary};
         --secondary-color: ${secondary};
         --accent-color: ${accent};
         --text-color: ${text};
         --background-color: ${background};
         --font-family: ${font}, sans-serif;
      }
      body {
         font-family: var(--font-family);
         color: var(--text-color);
         background-color: var(--background-color);
      }
      .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
      .btn-secondary { background-color: var(--secondary-color); border-color: var(--secondary-color); }
      .text-primary { color: var(--primary-color) !important; }
      .bg-primary { background-color: var(--primary-color) !important; }
      .btn:hover, .btn:focus,
      .tp-btn:hover, .tp-btn:focus,
      .tp-btn-lg:hover, .tp-btn-lg:focus { color: #fff !important; }

      /*
       * The theme gives every <input> a white border, which suits the dark
       * footer but makes fields invisible on the light contact form. Restore a
       * visible edge there, and give all controls a clear focus ring.
       */
      /*
       * Every theme script is deferred, so there is a window between first
       * paint and Swiper initialising. Without this the hero paints all of its
       * slides stacked on top of each other, with no background. Show only the
       * first slide until Swiper takes over and adds its own classes.
       */
      .tp-hero-slider-zoom:not(.swiper-initialized):not(.swiper-container-initialized)
         .swiper-slide:not(:first-child) {
         display: none;
      }

      /*
       * Once Swiper is running, drive the crossfade from the active class.
       *
       * The fade effect is supposed to set each slide's opacity inline, but the
       * build bundled with this theme leaves every slide at opacity 1, so all of
       * them paint on top of each other. That stays hidden only while the last
       * slide's background image covers the rest — before those images load,
       * every slide's text shows at once.
       *
       * !important is required because it overrides those inline values. The
       * bundled stylesheet already sets transition-property: opacity on these
       * slides, so the crossfade still animates.
       */
      .tp-hero-slider-zoom.swiper-initialized .swiper-slide,
      .tp-hero-slider-zoom.swiper-container-initialized .swiper-slide {
         opacity: 0 !important;
      }
      .tp-hero-slider-zoom.swiper-initialized .swiper-slide-active,
      .tp-hero-slider-zoom.swiper-container-initialized .swiper-slide-active {
         opacity: 1 !important;
      }

      /*
       * Hero text is white. Until the background photo downloads there is
       * nothing behind it, so the heading sits white-on-white and is
       * unreadable. Fall back to the brand colour, which the photo then covers.
       */
      .tp-hero-bg {
         background-color: var(--primary-color);
         background-size: cover;
         background-position: center;
      }

      .tp-contact-form .form-control {
         border: 1px solid #ced4da;
      }
      .tp-contact-form .form-control:focus {
         border-color: var(--primary-color);
         box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary-color) 25%, transparent);
      }
      .tp-contact-form .form-label {
         font-weight: 500;
         margin-bottom: 6px;
      }
      :where(a, button, input, textarea, select):focus-visible {
         outline: 2px solid var(--primary-color);
         outline-offset: 2px;
      }
   </style>
${meta.head ?? ""}
</head>
<body>
   <div class="preloader">
      <div class="loading">
         <div class="loading-dots">
            <div class="loading-dot"></div>
            <div class="loading-dot"></div>
            <div class="loading-dot"></div>
         </div>
      </div>
      <div class="loading-text" style="color:#fff; padding-left:10px">Loading…</div>
   </div>

   <div class="back-to-top-wrapper">
      <button id="back_to_top" type="button" class="back-to-top-btn" aria-label="Back to top">
         <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
   </div>

   <div class="tp-search-body-overlay"></div>
   <div class="tp-search-form-toggle">
      <div class="container">
         <div class="row mb-70">
            <div class="col-lg-12">
               <div class="tp-search-top d-flex justify-content-between align-items-center">
                  <div class="cm-search-logo">
                     <a href="/"><img src="/assets/img/logo/logo-black.png" alt="${esc(siteName)}"></a>
                  </div>
                  <button class="tp-search-close" aria-label="Close search"><i class="fa-light fa-xmark"></i></button>
               </div>
            </div>
         </div>
         <div class="row justify-content-center">
            <div class="col-lg-12">
               <div class="tp-search-form">
                  <form role="search" onsubmit="return false;">
                     <div class="tp-search-form-input position-relative">
                        <label class="visually-hidden" for="site-search">Search</label>
                        <input id="site-search" type="search" name="q" placeholder="What are you looking for?" autocomplete="off">
                        <span class="tp-search-focus-border"></span>
                        <button class="tp-search-form-icon" type="submit" aria-label="Search"><i class="fa-sharp fa-regular fa-magnifying-glass"></i></button>
                        <div class="tp-search-suggestions" style="display:none;"></div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>

${header(content, meta.url)}

   <main>
${body}
   </main>

${footer(content)}

   <script src="/assets/js/vendor/jquery.js"></script>
${SCRIPTS.map((f) => `   <script defer src="/assets/js/${f}"></script>`).join("\n")}
   <script type="module" src="/assets/js/site.js"></script>
${meta.scripts ?? ""}
</body>
</html>`;
}

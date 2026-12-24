/**
 * Page builders.
 *
 * Each returns a complete HTML document. Section markup reuses the theme's
 * existing class names so the stylesheets in public/assets style it unchanged.
 */

import type { Content, Service } from "./lib/content.js";
import { banner, cta, page } from "./lib/layout.js";
import { esc, formatDate, list, plain, raw, stars } from "./lib/html.js";

/** A file to write, relative to the output directory. */
export interface Output {
  path: string;
  html: string;
}

const media = (path: string | null): string | null =>
  path ? (path.startsWith("http") ? path : `/storage/${path}`) : null;

const PLACEHOLDER = "/assets/img/logo/logo-black.png";

interface AboutFeature {
  title: string;
  description: string;
}
interface AboutStat {
  number: string;
  label: string;
}

function sectionTitle(eyebrow: string, title: string, lead?: string): string {
  return `<div class="row justify-content-center">
   <div class="col-lg-8">
      <div class="tp-section-title-wrapper text-center mb-60">
         <span class="tp-section-subtitle tp-text-theme-secondary fw-500 d-inline-block mb-10">${esc(eyebrow)}</span>
         <h2 class="tp-section-title fs-40 fs-xs-26 fw-500 mb-15">${esc(title)}</h2>
         ${lead ? `<p class="mb-0">${esc(lead)}</p>` : ""}
      </div>
   </div>
</div>`;
}

function serviceCard(service: Service): string {
  const image = media(service.image) ?? PLACEHOLDER;
  const blurb = plain(service.shortDescription || service.description, 140);
  return `<div class="col-lg-4 col-md-6 mb-30">
   <div class="tp-service-item h-100 tp-round-15 p-30 border-full-1">
      <div class="tp-service-thumb mb-20">
         <img src="${esc(image)}" alt="${esc(service.title)}" class="img-fluid tp-round-15" loading="lazy" width="400" height="260">
      </div>
      ${service.icon ? `<span class="tp-service-icon d-inline-block mb-15"><i class="${esc(service.icon)}"></i></span>` : ""}
      <h3 class="tp-service-title fs-24 fw-500 mb-10">
         <a href="/services/${esc(service.slug)}/">${esc(service.title)}</a>
      </h3>
      <p class="mb-20">${esc(blurb)}</p>
      <a href="/services/${esc(service.slug)}/" class="tp-link tp-text-theme-secondary fw-500">
         Learn more <i class="fa-sharp fa-regular fa-arrow-right ms-1"></i>
      </a>
   </div>
</div>`;
}

export function home(content: Content): Output {
  const s = content.settings;
  const slides = content.heroSlides;
  const features = s.objectList<AboutFeature>("about_features_json");
  const statistics = s.objectList<AboutStat>("about_statistics_json");
  const featured = content.services.filter((x) => x.isFeatured);
  const showcase = (featured.length > 0 ? featured : content.services).slice(0, 6);
  const reviews = content.testimonials.slice(0, 6);

  const hero =
    slides.length > 0
      ? `<section class="tp-hero-area p-relative">
   <div class="swiper tp-hero-slider-active">
      <div class="swiper-wrapper">
         ${slides
           .map((slide) => {
             const bg = media(slide.backgroundImage);
             return `<div class="swiper-slide">
            <div class="tp-hero-item p-relative d-flex align-items-center" ${
              bg
                ? `style="background-image:url('${esc(bg)}');background-size:cover;background-position:center;"`
                : ""
            }>
               <div class="tp-hero-overlay"></div>
               <div class="container p-relative">
                  <div class="row">
                     <div class="col-lg-9">
                        <div class="tp-hero-content">
                           ${slide.subtitle ? `<span class="tp-hero-subtitle tp-text-theme-secondary fw-500 d-inline-block mb-15">${esc(slide.subtitle)}</span>` : ""}
                           <h2 class="tp-hero-title tp-text-common-white fs-60 fs-xs-32 fw-600 mb-20">${esc(slide.title)}</h2>
                           ${slide.description ? `<p class="tp-text-grey-3 mb-35 fs-18">${esc(plain(slide.description, 220))}</p>` : ""}
                           <div class="tp-hero-btn d-flex flex-wrap gap-3">
                              <a href="${esc(slide.buttonUrl || "/contact/")}" class="tp-btn-lg d-inline-block tp-round-15 fs-16 tp-bg-theme-secondary tp-text-common-white fw-500">${esc(slide.buttonText || "Get started")}</a>
                              <a href="/services/" class="tp-btn-lg tp-btn-outline d-inline-block tp-round-15 fs-16 tp-text-common-white fw-500">Our services</a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>`;
           })
           .join("\n")}
      </div>
      <div class="tp-hero-pagination swiper-pagination"></div>
   </div>
</section>`
      : "";

  const statsBlock =
    statistics.length > 0
      ? `<section class="tp-counter-area pt-80 pb-50 tp-bg-theme-primary">
   <div class="container">
      <div class="row">
         ${statistics
           .map(
             (stat) => `<div class="col-lg-3 col-md-6 mb-30">
            <div class="tp-counter-item text-center">
               <h3 class="tp-counter-number tp-text-common-white fs-48 fw-600 mb-5">${esc(stat.number)}</h3>
               <p class="tp-text-grey-3 mb-0">${esc(stat.label)}</p>
            </div>
         </div>`,
           )
           .join("\n")}
      </div>
   </div>
</section>`
      : "";

  const body = `${hero}

<section class="tp-about-area pt-120 pb-90">
   <div class="container">
      <div class="row align-items-center">
         <div class="col-lg-6 mb-30">
            <div class="tp-about-content">
               <span class="tp-section-subtitle tp-text-theme-secondary fw-500 d-inline-block mb-10">About us</span>
               <h2 class="tp-section-title fs-40 fs-xs-26 fw-500 mb-20">${esc(s.get("about_tagline", "Always Going the Extra Mile"))}</h2>
               <div class="tp-about-text mb-30">${raw(s.get("about_description_content"))}</div>
               <a href="/about/" class="tp-btn-lg d-inline-block tp-round-15 fs-16 tp-bg-theme-primary tp-text-common-white fw-500">More about us</a>
            </div>
         </div>
         <div class="col-lg-6 mb-30">
            <div class="row">
               ${list(
                 features.slice(0, 4),
                 (feature) => `<div class="col-md-6 mb-25">
                  <div class="tp-about-feature h-100 p-25 tp-round-15 border-full-1">
                     <h4 class="fs-20 fw-500 mb-10">${esc(feature.title)}</h4>
                     <p class="mb-0">${esc(plain(feature.description, 130))}</p>
                  </div>
               </div>`,
               )}
            </div>
         </div>
      </div>
   </div>
</section>

${statsBlock}

<section class="tp-service-area pt-120 pb-90">
   <div class="container">
      ${sectionTitle("What we do", "Our services", s.get("site_tagline"))}
      <div class="row">
         ${list(
           showcase,
           serviceCard,
           '<div class="col-12 text-center"><p class="mb-0">Services are being updated.</p></div>',
         )}
      </div>
      <div class="row">
         <div class="col-12 text-center mt-20">
            <a href="/services/" class="tp-btn-lg d-inline-block tp-round-15 fs-16 tp-bg-theme-primary tp-text-common-white fw-500">All services</a>
         </div>
      </div>
   </div>
</section>

<section class="tp-testimonial-area pt-120 pb-90 tp-bg-grey-1" id="reviews">
   <div class="container">
      ${sectionTitle("Reviews", "What our clients say")}
      <div class="row">
         ${list(
           reviews,
           (review) => `<div class="col-lg-4 col-md-6 mb-30">
            <div class="tp-testimonial-item h-100 p-30 tp-round-15 bg-white">
               <div class="tp-testimonial-rating tp-text-theme-secondary mb-15">${stars(review.rating)}</div>
               <p class="mb-20">${esc(plain(review.content, 220))}</p>
               <h4 class="fs-18 fw-500 mb-0">${esc(review.name)}</h4>
               ${review.role ? `<span class="fs-14">${esc(review.role)}</span>` : ""}
            </div>
         </div>`,
           '<div class="col-12 text-center"><p class="mb-0">No reviews yet.</p></div>',
         )}
      </div>
   </div>
</section>

${cta(content)}`;

  return {
    path: "index.html",
    html: page(
      {
        title: "",
        description: s.get("site_description"),
        url: "/",
      },
      content,
      body,
    ),
  };
}

export function about(content: Content): Output {
  const s = content.settings;
  const values = s.objectList<AboutFeature>("about_values_json");
  const why = s.objectList<AboutFeature>("about_why_choose_us_json");

  const body = `${banner("About us", [{ label: "Home", href: "/" }, { label: "About us" }])}

<section class="tp-about-area pt-120 pb-90" id="brief">
   <div class="container">
      <div class="row">
         <div class="col-lg-8">
            <span class="tp-section-subtitle tp-text-theme-secondary fw-500 d-inline-block mb-10">Who we are</span>
            <h2 class="tp-section-title fs-40 fs-xs-26 fw-500 mb-25">${esc(s.get("about_full_name", "Geetee Management Services LLC"))}</h2>
            <div class="tp-about-text mb-40">${raw(s.get("about_description_content"))}</div>

            <h3 class="fs-28 fw-500 mb-15">Our mission</h3>
            <div class="tp-about-text mb-40">${raw(s.get("about_mission_content"))}</div>

            <h3 class="fs-28 fw-500 mb-15">Our vision</h3>
            <div class="tp-about-text mb-40">${raw(s.get("about_vision_content"))}</div>

            <h3 class="fs-28 fw-500 mb-15">In the community</h3>
            <div class="tp-about-text">${raw(s.get("about_community_focus_content"))}</div>
         </div>
         <div class="col-lg-4">
            <div class="tp-about-sidebar p-30 tp-round-15 border-full-1">
               <h4 class="fs-20 fw-500 mb-20">At a glance</h4>
               <ul class="list-unstyled mb-0">
                  <li class="mb-15"><strong>Founded</strong><br>${esc(s.get("about_founded", "2022"))}</li>
                  <li class="mb-15"><strong>Location</strong><br>${esc(s.get("about_location"))}</li>
                  <li class="mb-15"><strong>Hours</strong><br>${esc(s.get("about_hours"))}</li>
                  <li class="mb-15"><strong>Type</strong><br>${esc(s.get("about_type"))}</li>
                  <li class="mb-0"><strong>Phone</strong><br><a href="tel:${esc(s.get("contact_phone"))}">${esc(s.get("contact_phone"))}</a></li>
               </ul>
            </div>
         </div>
      </div>
   </div>
</section>

${
  values.length > 0
    ? `<section class="tp-values-area pt-100 pb-70 tp-bg-grey-1">
   <div class="container">
      ${sectionTitle("What guides us", "Our values")}
      <div class="row">
         ${values
           .map(
             (v) => `<div class="col-lg-4 col-md-6 mb-30">
            <div class="tp-value-item h-100 p-30 tp-round-15 bg-white">
               <h4 class="fs-20 fw-500 mb-10">${esc(v.title)}</h4>
               <p class="mb-0">${esc(v.description)}</p>
            </div>
         </div>`,
           )
           .join("\n")}
      </div>
   </div>
</section>`
    : ""
}

${
  why.length > 0
    ? `<section class="tp-why-area pt-120 pb-90">
   <div class="container">
      ${sectionTitle("Why us", "Why choose Geetee")}
      <div class="row">
         ${why
           .map(
             (v) => `<div class="col-lg-4 col-md-6 mb-30">
            <div class="tp-why-item h-100 p-30 tp-round-15 border-full-1">
               <h4 class="fs-20 fw-500 mb-10">${esc(v.title)}</h4>
               <p class="mb-0">${esc(v.description)}</p>
            </div>
         </div>`,
           )
           .join("\n")}
      </div>
   </div>
</section>`
    : ""
}

<section class="tp-team-area pt-100 pb-90 tp-bg-grey-1" id="team">
   <div class="container">
      ${sectionTitle("Our people", "Meet the team")}
      <div class="row justify-content-center">
         ${list(
           content.team,
           (member) => `<div class="col-lg-4 col-md-6 mb-30">
            <div class="tp-team-item h-100 text-center p-30 tp-round-15 bg-white">
               <div class="tp-team-thumb mb-20">
                  <img src="${esc(media(member.photo) ?? PLACEHOLDER)}" alt="${esc(member.name)}" class="img-fluid tp-round-15" loading="lazy" width="320" height="320">
               </div>
               <h4 class="fs-20 fw-500 mb-5">${esc(member.name)}</h4>
               ${member.position ? `<span class="tp-text-theme-secondary d-block mb-10">${esc(member.position)}</span>` : ""}
               ${member.bio ? `<p class="mb-0">${esc(plain(member.bio, 160))}</p>` : ""}
            </div>
         </div>`,
           '<div class="col-12 text-center"><p class="mb-0">Team profiles are being updated.</p></div>',
         )}
      </div>
   </div>
</section>

${cta(content)}`;

  return {
    path: "about/index.html",
    html: page(
      {
        title: "About us",
        description: plain(s.get("about_description_content"), 160),
        url: "/about/",
      },
      content,
      body,
    ),
  };
}

export function certifications(content: Content): Output {
  const s = content.settings;
  const listed = s.stringList("about_certifications_json");

  const body = `${banner("Certifications", [
    { label: "Home", href: "/" },
    { label: "About us", href: "/about/" },
    { label: "Certifications" },
  ])}

<section class="tp-certification-area pt-120 pb-90">
   <div class="container">
      ${sectionTitle("Credentials", "Our certifications")}
      <div class="row">
         ${list(
           content.certifications,
           (cert) => `<div class="col-lg-4 col-md-6 mb-30">
            <div class="tp-cert-item h-100 p-30 tp-round-15 border-full-1 text-center">
               ${cert.image ? `<img src="${esc(media(cert.image))}" alt="${esc(cert.title)}" class="img-fluid tp-round-15 mb-20" loading="lazy">` : ""}
               <h4 class="fs-20 fw-500 mb-10">${esc(cert.title)}</h4>
               ${cert.issuer ? `<span class="tp-text-theme-secondary d-block mb-10">${esc(cert.issuer)}</span>` : ""}
               ${cert.description ? `<p class="mb-0">${esc(plain(cert.description, 160))}</p>` : ""}
            </div>
         </div>`,
         )}
      </div>

      ${
        listed.length > 0
          ? `<div class="row mt-40">
         <div class="col-lg-8 offset-lg-2">
            <div class="tp-cert-list p-30 tp-round-15 tp-bg-grey-1">
               <h4 class="fs-20 fw-500 mb-20">Qualifications held</h4>
               <ul class="mb-0">
                  ${listed.map((item) => `<li class="mb-10">${esc(item)}</li>`).join("\n                  ")}
               </ul>
            </div>
         </div>
      </div>`
          : ""
      }
   </div>
</section>

${cta(content)}`;

  return {
    path: "about/certifications/index.html",
    html: page(
      {
        title: "Certifications",
        description: "Professional certifications and qualifications held by Geetee Management Services.",
        url: "/about/certifications/",
      },
      content,
      body,
    ),
  };
}

export function servicesIndex(content: Content): Output {
  const body = `${banner("Services", [{ label: "Home", href: "/" }, { label: "Services" }])}

<section class="tp-service-area pt-120 pb-90">
   <div class="container">
      ${sectionTitle("What we do", "How we can help", content.settings.get("seo_description"))}
      <div class="row">
         ${list(
           content.services,
           serviceCard,
           '<div class="col-12 text-center"><p class="mb-0">Services are being updated.</p></div>',
         )}
      </div>
   </div>
</section>

${cta(content)}`;

  return {
    path: "services/index.html",
    html: page(
      {
        title: "Services",
        description: plain(content.settings.get("seo_description"), 160),
        url: "/services/",
      },
      content,
      body,
    ),
  };
}

export function serviceShow(content: Content, service: Service): Output {
  const others = content.services.filter((x) => x.slug !== service.slug).slice(0, 3);
  const image = media(service.image);

  const body = `${banner(service.title, [
    { label: "Home", href: "/" },
    { label: "Services", href: "/services/" },
    { label: service.title },
  ])}

<section class="tp-service-details-area pt-120 pb-90">
   <div class="container">
      <div class="row">
         <div class="col-lg-8 mb-40">
            ${image ? `<div class="tp-service-details-thumb mb-30"><img src="${esc(image)}" alt="${esc(service.title)}" class="img-fluid tp-round-15" width="800" height="480"></div>` : ""}
            <h2 class="fs-36 fs-xs-26 fw-500 mb-20">${esc(service.title)}</h2>
            ${service.shortDescription ? `<p class="fs-18 mb-25">${esc(service.shortDescription)}</p>` : ""}
            <div class="tp-service-details-text">${raw(service.description)}</div>

            ${
              service.features.length > 0
                ? `<div class="tp-service-features mt-35">
               <h3 class="fs-24 fw-500 mb-20">What's included</h3>
               <ul class="tp-list-check">
                  ${service.features.map((f) => `<li class="mb-10"><i class="fa-solid fa-check tp-text-theme-secondary me-2"></i>${esc(f)}</li>`).join("\n                  ")}
               </ul>
            </div>`
                : ""
            }
         </div>
         <div class="col-lg-4">
            <div class="tp-service-sidebar p-30 tp-round-15 tp-bg-grey-1 mb-30">
               <h4 class="fs-20 fw-500 mb-20">Other services</h4>
               <ul class="list-unstyled mb-25">
                  ${others.map((o) => `<li class="mb-10"><a href="/services/${esc(o.slug)}/">${esc(o.title)}</a></li>`).join("\n                  ")}
               </ul>
               <a href="/contact/" class="tp-btn-lg d-block text-center tp-round-15 fs-16 tp-bg-theme-secondary tp-text-common-white fw-500">Request a quote</a>
            </div>
         </div>
      </div>
   </div>
</section>

${cta(content)}`;

  return {
    path: `services/${service.slug}/index.html`,
    html: page(
      {
        title: service.title,
        description: plain(service.shortDescription || service.description, 160),
        url: `/services/${service.slug}/`,
      },
      content,
      body,
    ),
  };
}

export function portfolioIndex(content: Content): Output {
  const body = `${banner("Portfolio", [{ label: "Home", href: "/" }, { label: "Portfolio" }])}

<section class="tp-portfolio-area pt-120 pb-90">
   <div class="container">
      ${sectionTitle("Our work", "Selected projects")}
      <div class="row">
         ${list(
           content.projects,
           (project) => `<div class="col-lg-4 col-md-6 mb-30">
            <div class="tp-portfolio-item h-100 tp-round-15 border-full-1 overflow-hidden">
               <div class="tp-portfolio-thumb">
                  <img src="${esc(media(project.image) ?? PLACEHOLDER)}" alt="${esc(project.title)}" class="img-fluid" loading="lazy" width="400" height="280">
               </div>
               <div class="p-25">
                  <h3 class="fs-22 fw-500 mb-10"><a href="/portfolio/${esc(project.slug)}/">${esc(project.title)}</a></h3>
                  <p class="mb-0">${esc(plain(project.description, 120))}</p>
               </div>
            </div>
         </div>`,
           '<div class="col-12 text-center"><p class="mb-0">Projects are being added.</p></div>',
         )}
      </div>
   </div>
</section>

${cta(content)}`;

  return {
    path: "portfolio/index.html",
    html: page(
      { title: "Portfolio", description: "Selected work from Geetee Management Services.", url: "/portfolio/" },
      content,
      body,
    ),
  };
}

export function portfolioShow(
  content: Content,
  project: Content["projects"][number],
): Output {
  const body = `${banner(project.title, [
    { label: "Home", href: "/" },
    { label: "Portfolio", href: "/portfolio/" },
    { label: project.title },
  ])}

<section class="tp-portfolio-details-area pt-120 pb-90">
   <div class="container">
      <div class="row">
         <div class="col-lg-8">
            ${project.image ? `<div class="mb-30"><img src="${esc(media(project.image))}" alt="${esc(project.title)}" class="img-fluid tp-round-15" width="800" height="500"></div>` : ""}
            <h2 class="fs-36 fs-xs-26 fw-500 mb-20">${esc(project.title)}</h2>
            <div class="tp-portfolio-text">${raw(project.description)}</div>
         </div>
         <div class="col-lg-4">
            <div class="p-30 tp-round-15 tp-bg-grey-1">
               <h4 class="fs-20 fw-500 mb-20">Project details</h4>
               <ul class="list-unstyled mb-0">
                  ${project.client ? `<li class="mb-15"><strong>Client</strong><br>${esc(project.client)}</li>` : ""}
                  ${project.completedAt ? `<li class="mb-0"><strong>Completed</strong><br>${esc(formatDate(project.completedAt))}</li>` : ""}
               </ul>
            </div>
         </div>
      </div>
   </div>
</section>

${cta(content)}`;

  return {
    path: `portfolio/${project.slug}/index.html`,
    html: page(
      {
        title: project.title,
        description: plain(project.description, 160),
        url: `/portfolio/${project.slug}/`,
      },
      content,
      body,
    ),
  };
}

export function blogIndex(content: Content): Output {
  const body = `${banner("Blog", [{ label: "Home", href: "/" }, { label: "Blog" }])}

<section class="tp-blog-area pt-120 pb-90">
   <div class="container">
      <div class="row">
         ${list(
           content.posts,
           (post) => `<div class="col-lg-4 col-md-6 mb-30">
            <div class="tp-blog-item h-100 tp-round-15 border-full-1 overflow-hidden">
               <div class="tp-blog-thumb">
                  <img src="${esc(media(post.image) ?? PLACEHOLDER)}" alt="${esc(post.title)}" class="img-fluid" loading="lazy" width="400" height="260">
               </div>
               <div class="p-25">
                  ${post.publishedAt ? `<span class="tp-blog-date fs-14 tp-text-theme-secondary d-block mb-10">${esc(formatDate(post.publishedAt))}</span>` : ""}
                  <h3 class="fs-22 fw-500 mb-10"><a href="/blog/${esc(post.slug)}/">${esc(post.title)}</a></h3>
                  <p class="mb-0">${esc(plain(post.excerpt || post.content, 130))}</p>
               </div>
            </div>
         </div>`,
           '<div class="col-12 text-center"><p class="mb-0">No articles published yet.</p></div>',
         )}
      </div>
   </div>
</section>

${cta(content)}`;

  return {
    path: "blog/index.html",
    html: page(
      { title: "Blog", description: "News and updates from Geetee Management Services.", url: "/blog/" },
      content,
      body,
    ),
  };
}

export function blogShow(content: Content, post: Content["posts"][number]): Output {
  const body = `${banner(post.title, [
    { label: "Home", href: "/" },
    { label: "Blog", href: "/blog/" },
    { label: post.title },
  ])}

<section class="tp-blog-details-area pt-120 pb-90">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-8">
            ${post.image ? `<div class="mb-30"><img src="${esc(media(post.image))}" alt="${esc(post.title)}" class="img-fluid tp-round-15" width="800" height="480"></div>` : ""}
            ${post.publishedAt ? `<span class="tp-text-theme-secondary d-block mb-15">${esc(formatDate(post.publishedAt))}</span>` : ""}
            <h1 class="fs-36 fs-xs-26 fw-500 mb-25">${esc(post.title)}</h1>
            <div class="tp-blog-details-text">${raw(post.content)}</div>
         </div>
      </div>
   </div>
</section>

${cta(content)}`;

  return {
    path: `blog/${post.slug}/index.html`,
    html: page(
      {
        title: post.title,
        description: plain(post.excerpt || post.content, 160),
        url: `/blog/${post.slug}/`,
      },
      content,
      body,
    ),
  };
}

export function events(content: Content): Output {
  const body = `${banner("Events", [{ label: "Home", href: "/" }, { label: "Events" }])}

<section class="tp-event-area pt-120 pb-90">
   <div class="container">
      ${sectionTitle("What's on", "Events")}
      <div class="row">
         ${list(
           content.events,
           (event) => `<div class="col-lg-6 mb-30">
            <div class="tp-event-item h-100 p-30 tp-round-15 border-full-1">
               ${event.startsAt ? `<span class="tp-text-theme-secondary fw-500 d-block mb-10">${esc(formatDate(event.startsAt))}</span>` : ""}
               <h3 class="fs-22 fw-500 mb-10">${esc(event.title)}</h3>
               ${event.location ? `<p class="mb-10"><i class="fa-regular fa-location-dot me-2"></i>${esc(event.location)}</p>` : ""}
               <p class="mb-0">${esc(plain(event.description, 180))}</p>
            </div>
         </div>`,
           '<div class="col-12 text-center"><p class="mb-0">No events scheduled.</p></div>',
         )}
      </div>
   </div>
</section>

${cta(content)}`;

  return {
    path: "events/index.html",
    html: page(
      { title: "Events", description: "Upcoming and past events.", url: "/events/" },
      content,
      body,
    ),
  };
}

export function faqs(content: Content): Output {
  const grouped = new Map<string, Content["faqs"]>();
  for (const faq of content.faqs) {
    const key = faq.category ?? "General";
    const bucket = grouped.get(key) ?? [];
    bucket.push(faq);
    grouped.set(key, bucket);
  }

  let counter = 0;
  const sections = [...grouped.entries()]
    .map(([category, items]) => {
      const entries = items
        .map((faq) => {
          counter += 1;
          const id = `faq-${counter}`;
          return `<div class="accordion-item mb-15 tp-round-15 border-full-1 overflow-hidden">
   <h3 class="accordion-header">
      <button class="accordion-button collapsed fw-500" type="button" data-bs-toggle="collapse" data-bs-target="#${id}" aria-expanded="false" aria-controls="${id}">
         ${esc(faq.question)}
      </button>
   </h3>
   <div id="${id}" class="accordion-collapse collapse">
      <div class="accordion-body">${raw(faq.answer)}</div>
   </div>
</div>`;
        })
        .join("\n");

      return `<div class="mb-50">
   <h2 class="fs-28 fw-500 mb-25">${esc(category)}</h2>
   <div class="accordion">${entries}</div>
</div>`;
    })
    .join("\n");

  const body = `${banner("FAQs", [{ label: "Home", href: "/" }, { label: "FAQs" }])}

<section class="tp-faq-area pt-120 pb-90">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-9">
            ${content.faqs.length > 0 ? sections : '<p class="text-center mb-0">No questions published yet.</p>'}
         </div>
      </div>
   </div>
</section>

${cta(content)}`;

  return {
    path: "faqs/index.html",
    html: page(
      { title: "FAQs", description: "Answers to common questions.", url: "/faqs/" },
      content,
      body,
    ),
  };
}

export function contact(content: Content): Output {
  const s = content.settings;
  const address = s.get("contact_address");
  const email = s.get("contact_email");
  const phone = s.get("contact_phone");
  const whatsapp = s.get("contact_whatsapp");
  const hours = s.get("contact_hours") || s.get("office_hours");

  const body = `${banner("Contact", [{ label: "Home", href: "/" }, { label: "Contact" }])}

<section class="tp-contact-area pt-120 pb-90">
   <div class="container">
      <div class="row">
         <div class="col-lg-5 mb-40">
            <span class="tp-section-subtitle tp-text-theme-secondary fw-500 d-inline-block mb-10">Get in touch</span>
            <h2 class="tp-section-title fs-40 fs-xs-26 fw-500 mb-25">Talk to us</h2>
            <p class="mb-30">Call, email or drop by during office hours. We respond to messages within one business day.</p>

            <ul class="tp-contact-info list-unstyled mb-0">
               ${address ? `<li class="mb-25"><strong class="d-block mb-5">Office</strong><a href="https://www.google.com/maps/search/${encodeURIComponent(address)}" target="_blank" rel="noopener">${esc(address)}</a></li>` : ""}
               ${phone ? `<li class="mb-25"><strong class="d-block mb-5">Phone</strong><a href="tel:${esc(phone)}">${esc(phone)}</a></li>` : ""}
               ${whatsapp ? `<li class="mb-25"><strong class="d-block mb-5">WhatsApp</strong><a href="https://wa.me/${esc(whatsapp.replace(/[^0-9]/g, ""))}" target="_blank" rel="noopener">${esc(whatsapp)}</a></li>` : ""}
               ${email ? `<li class="mb-25"><strong class="d-block mb-5">Email</strong><a href="mailto:${esc(email)}">${esc(email)}</a></li>` : ""}
               ${hours ? `<li class="mb-0"><strong class="d-block mb-5">Hours</strong>${esc(hours)}</li>` : ""}
            </ul>
         </div>
         <div class="col-lg-7">
            <div class="tp-contact-form p-40 tp-round-15 border-full-1">
               <h3 class="fs-24 fw-500 mb-25">Send a message</h3>
               <div id="contact-messages" class="mb-20" role="status" aria-live="polite"></div>
               <form id="contact-form" data-inert-form="contact">
                  <div class="row">
                     <div class="col-md-6 mb-20">
                        <label class="form-label" for="contact-name">Name</label>
                        <input class="form-control" id="contact-name" name="name" type="text" required>
                     </div>
                     <div class="col-md-6 mb-20">
                        <label class="form-label" for="contact-email">Email</label>
                        <input class="form-control" id="contact-email" name="email" type="email" required>
                     </div>
                     <div class="col-md-6 mb-20">
                        <label class="form-label" for="contact-phone">Phone</label>
                        <input class="form-control" id="contact-phone" name="phone" type="tel">
                     </div>
                     <div class="col-md-6 mb-20">
                        <label class="form-label" for="contact-subject">Subject</label>
                        <input class="form-control" id="contact-subject" name="subject" type="text">
                     </div>
                     <div class="col-12 mb-20">
                        <label class="form-label" for="contact-message">Message</label>
                        <textarea class="form-control" id="contact-message" name="message" rows="5" required></textarea>
                     </div>
                     <div class="col-12">
                        <button type="submit" class="tp-btn-lg d-inline-block tp-round-15 fs-16 tp-bg-theme-secondary tp-text-common-white fw-500">Send message</button>
                     </div>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</section>`;

  return {
    path: "contact/index.html",
    html: page(
      {
        title: "Contact",
        description: `Contact ${s.get("site_name")} — ${address}`,
        url: "/contact/",
      },
      content,
      body,
    ),
  };
}

export function legal(
  content: Content,
  slug: string,
  title: string,
  settingKey: string,
): Output {
  const html = content.settings.get(settingKey);

  const body = `${banner(title, [{ label: "Home", href: "/" }, { label: title }])}

<section class="tp-legal-area pt-120 pb-90">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-8">
            <div class="tp-legal-text">
               ${html ? raw(html) : `<p>This policy is being prepared. For questions in the meantime, contact <a href="mailto:${esc(content.settings.get("contact_email"))}">${esc(content.settings.get("contact_email"))}</a>.</p>`}
            </div>
         </div>
      </div>
   </div>
</section>`;

  return {
    path: `${slug}/index.html`,
    html: page(
      { title, description: `${title} for ${content.settings.get("site_name")}.`, url: `/${slug}/` },
      content,
      body,
    ),
  };
}

export function notFound(content: Content): Output {
  const body = `<section class="tp-error-area pt-150 pb-150">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-7 text-center">
            <h1 class="fs-60 fs-xs-36 fw-600 mb-20">Page not found</h1>
            <p class="mb-35">The page you were looking for isn't here. It may have moved, or the link may be out of date.</p>
            <a href="/" class="tp-btn-lg d-inline-block tp-round-15 fs-16 tp-bg-theme-secondary tp-text-common-white fw-500">Back to home</a>
         </div>
      </div>
   </div>
</section>`;

  return {
    path: "404.html",
    html: page({ title: "Page not found", url: "/404.html" }, content, body),
  };
}

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Vee Innovate — SaaS Products That Scale Businesses</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
<style>
:root{
  --primary:#7C3AED;
  --primary-light:#9F67FF;
  --accent:#06B6D4;
  --dark:#0A0A0F;
  --dark2:#111118;
  --dark3:#1A1A2E;
  --card:#16162A;
  --border:#2A2A45;
  --text:#E2E8F0;
  --muted:#94A3B8;
  --gradient:linear-gradient(135deg,#7C3AED,#06B6D4);
}
*{margin:0;padding:0;box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{background:var(--dark);color:var(--text);font-family:'Segoe UI',system-ui,sans-serif;overflow-x:hidden;}

/* SCROLLBAR */
::-webkit-scrollbar{width:6px;}
::-webkit-scrollbar-track{background:var(--dark);}
::-webkit-scrollbar-thumb{background:var(--primary);border-radius:3px;}

/* NAVBAR */
.navbar{background:rgba(10,10,15,.85);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);padding:16px 0;position:sticky;top:0;z-index:1000;transition:.3s;}
.navbar-brand{font-size:1.5rem;font-weight:800;background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.nav-link{color:var(--muted)!important;font-weight:500;transition:.2s;padding:6px 14px!important;border-radius:8px;}
.nav-link:hover{color:#fff!important;background:rgba(124,58,237,.15);}
.btn-nav{background:var(--gradient);color:#fff!important;border-radius:10px;padding:8px 22px!important;font-weight:600;}
.btn-nav:hover{opacity:.85;transform:translateY(-1px);}

/* HERO */
.hero{min-height:100vh;display:flex;align-items:center;position:relative;overflow:hidden;padding:120px 0 80px;}
.hero-bg{position:absolute;inset:0;background:radial-gradient(ellipse 80% 60% at 50% 0%,rgba(124,58,237,.25) 0%,transparent 70%),radial-gradient(ellipse 40% 40% at 80% 60%,rgba(6,182,212,.15) 0%,transparent 60%);pointer-events:none;}
.hero-grid{position:absolute;inset:0;background-image:linear-gradient(var(--border) 1px,transparent 1px),linear-gradient(90deg,var(--border) 1px,transparent 1px);background-size:60px 60px;opacity:.25;pointer-events:none;}
.badge-pill{display:inline-flex;align-items:center;gap:8px;background:rgba(124,58,237,.15);border:1px solid rgba(124,58,237,.35);color:var(--primary-light);padding:6px 16px;border-radius:50px;font-size:.85rem;font-weight:600;margin-bottom:24px;}
.hero h1{font-size:clamp(2.5rem,6vw,4.5rem);font-weight:900;line-height:1.1;letter-spacing:-1px;}
.gradient-text{background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.hero p{font-size:1.2rem;color:var(--muted);max-width:580px;line-height:1.7;}
.btn-primary-custom{background:var(--gradient);border:none;color:#fff;padding:14px 32px;border-radius:12px;font-weight:700;font-size:1rem;transition:.3s;display:inline-flex;align-items:center;gap:8px;}
.btn-primary-custom:hover{transform:translateY(-3px);box-shadow:0 20px 40px rgba(124,58,237,.4);color:#fff;}
.btn-outline-custom{background:transparent;border:1.5px solid var(--border);color:var(--text);padding:14px 32px;border-radius:12px;font-weight:600;font-size:1rem;transition:.3s;display:inline-flex;align-items:center;gap:8px;}
.btn-outline-custom:hover{border-color:var(--primary);color:var(--primary-light);transform:translateY(-3px);}
.hero-stats{display:flex;gap:40px;margin-top:48px;flex-wrap:wrap;}
.stat h3{font-size:2rem;font-weight:900;background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.stat p{color:var(--muted);font-size:.9rem;}
.hero-visual{position:relative;}
.hero-card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:24px;backdrop-filter:blur(10px);}
.hero-card-main{position:relative;z-index:2;}
.floating-card{position:absolute;background:var(--card);border:1px solid var(--border);border-radius:14px;padding:14px 18px;display:flex;align-items:center;gap:10px;font-size:.85rem;font-weight:600;white-space:nowrap;animation:float 3s ease-in-out infinite;}
.floating-card.c1{top:-20px;right:-20px;animation-delay:0s;}
.floating-card.c2{bottom:-20px;left:-20px;animation-delay:1s;}
.floating-card.c3{bottom:80px;right:-30px;animation-delay:.5s;}
@keyframes float{0%,100%{transform:translateY(0);}50%{transform:translateY(-10px);}}
.code-window{background:#0D0D1A;border-radius:12px;padding:20px;font-family:'Courier New',monospace;font-size:.8rem;line-height:1.8;}
.code-dot{width:12px;height:12px;border-radius:50%;display:inline-block;margin-right:6px;}
.dot-red{background:#FF5F57;} .dot-yellow{background:#FFBD2E;} .dot-green{background:#28C840;}
.code-purple{color:#A78BFA;} .code-cyan{color:#67E8F9;} .code-green{color:#6EE7B7;} .code-muted{color:#64748B;}

/* SECTIONS */
section{padding:100px 0;}
.section-tag{display:inline-flex;align-items:center;gap:8px;background:rgba(124,58,237,.1);border:1px solid rgba(124,58,237,.25);color:var(--primary-light);padding:5px 14px;border-radius:50px;font-size:.8rem;font-weight:600;margin-bottom:16px;}
.section-title{font-size:clamp(2rem,4vw,3rem);font-weight:900;letter-spacing:-.5px;}
.section-sub{color:var(--muted);font-size:1.05rem;max-width:600px;line-height:1.7;}

/* WHAT WE DO */
.services-bg{background:var(--dark2);}
.service-card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:32px;height:100%;transition:.4s;cursor:default;position:relative;overflow:hidden;}
.service-card::before{content:'';position:absolute;inset:0;background:var(--gradient);opacity:0;transition:.3s;border-radius:20px;}
.service-card:hover{transform:translateY(-8px);border-color:var(--primary);}
.service-card:hover::before{opacity:.05;}
.service-icon{width:56px;height:56px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:20px;}
.service-card h4{font-size:1.2rem;font-weight:700;margin-bottom:10px;}
.service-card p{color:var(--muted);font-size:.95rem;line-height:1.6;}
.service-card ul{color:var(--muted);font-size:.9rem;list-style:none;padding:0;margin-top:14px;}
.service-card ul li{padding:4px 0;display:flex;align-items:center;gap:8px;}
.service-card ul li::before{content:'→';color:var(--primary-light);}

/* PROCESS */
.process-step{display:flex;align-items:flex-start;gap:24px;margin-bottom:40px;position:relative;}
.step-num{min-width:56px;height:56px;border-radius:50%;background:var(--gradient);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:1.1rem;flex-shrink:0;}
.step-connector{position:absolute;left:27px;top:56px;width:2px;height:calc(100% - 16px);background:linear-gradient(var(--primary),transparent);}
.step-content h4{font-size:1.15rem;font-weight:700;margin-bottom:6px;}
.step-content p{color:var(--muted);font-size:.95rem;}
.process-visual{background:var(--card);border:1px solid var(--border);border-radius:24px;padding:32px;height:100%;}

/* CASE STUDIES */
.case-bg{background:var(--dark2);}
.case-card{background:var(--card);border:1px solid var(--border);border-radius:24px;padding:40px;height:100%;transition:.3s;}
.case-card:hover{border-color:var(--primary);transform:translateY(-6px);}
.case-logo{background:var(--gradient);width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1.1rem;color:#fff;margin-bottom:20px;}
.case-card h3{font-size:1.4rem;font-weight:800;margin-bottom:8px;}
.result-pill{display:inline-flex;align-items:center;gap:6px;background:rgba(6,182,212,.1);border:1px solid rgba(6,182,212,.25);color:var(--accent);padding:4px 12px;border-radius:50px;font-size:.8rem;font-weight:600;margin:4px 4px 0 0;}

/* SAAS PRODUCTS */
.product-card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:28px;transition:.3s;position:relative;overflow:hidden;}
.product-card:hover{border-color:var(--primary-light);transform:translateY(-6px);}
.soon-badge{position:absolute;top:16px;right:16px;background:rgba(124,58,237,.2);border:1px solid var(--primary);color:var(--primary-light);padding:3px 10px;border-radius:50px;font-size:.75rem;font-weight:700;}
.product-icon{font-size:2rem;margin-bottom:16px;}
.product-card h4{font-size:1.1rem;font-weight:700;margin-bottom:8px;}
.product-card p{color:var(--muted);font-size:.9rem;margin-bottom:16px;}
.feature-tag{display:inline-block;background:rgba(255,255,255,.05);border:1px solid var(--border);color:var(--muted);padding:3px 10px;border-radius:6px;font-size:.78rem;margin:2px;}

/* PRICING */
.pricing-bg{background:var(--dark2);}
.price-card{background:var(--card);border:1px solid var(--border);border-radius:24px;padding:36px;height:100%;transition:.3s;position:relative;}
.price-card.featured{border-color:var(--primary);background:linear-gradient(135deg,rgba(124,58,237,.1),rgba(6,182,212,.05));}
.popular-badge{position:absolute;top:-14px;left:50%;transform:translateX(-50%);background:var(--gradient);color:#fff;padding:4px 20px;border-radius:50px;font-size:.8rem;font-weight:700;white-space:nowrap;}
.price-card h3{font-size:1.2rem;font-weight:700;margin-bottom:6px;}
.price-amount{font-size:2.8rem;font-weight:900;line-height:1;}
.price-amount span{font-size:1rem;color:var(--muted);font-weight:400;}
.price-card ul{list-style:none;padding:0;margin:24px 0;}
.price-card ul li{padding:8px 0;display:flex;align-items:center;gap:10px;color:var(--muted);font-size:.95rem;border-bottom:1px solid var(--border);}
.price-card ul li:last-child{border:none;}
.price-card ul li i{color:var(--accent);}

/* TESTIMONIALS */
.testi-card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:28px;transition:.3s;}
.testi-card:hover{border-color:var(--primary);transform:translateY(-4px);}
.testi-card p{color:var(--muted);font-size:.97rem;line-height:1.7;margin-bottom:20px;font-style:italic;}
.testi-avatar{width:44px;height:44px;border-radius:50%;background:var(--gradient);display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;flex-shrink:0;}
.stars{color:#F59E0B;font-size:.9rem;margin-bottom:12px;}

/* CTA */
.cta-section{background:var(--dark2);}
.cta-box{background:linear-gradient(135deg,rgba(124,58,237,.2),rgba(6,182,212,.1));border:1px solid var(--primary);border-radius:32px;padding:80px 40px;text-align:center;position:relative;overflow:hidden;}
.cta-box::before{content:'';position:absolute;top:-50%;left:-50%;width:200%;height:200%;background:radial-gradient(circle,rgba(124,58,237,.15) 0%,transparent 60%);pointer-events:none;}

/* CONTACT */
.contact-form .form-control,.contact-form .form-select{background:var(--card);border:1px solid var(--border);color:var(--text);border-radius:12px;padding:14px 16px;}
.contact-form .form-control:focus,.contact-form .form-select:focus{background:var(--card);border-color:var(--primary);color:var(--text);box-shadow:0 0 0 3px rgba(124,58,237,.2);}
.contact-form .form-control::placeholder{color:var(--muted);}
.contact-info-item{display:flex;align-items:center;gap:16px;padding:20px;background:var(--card);border:1px solid var(--border);border-radius:16px;margin-bottom:16px;transition:.3s;}
.contact-info-item:hover{border-color:var(--primary);}
.contact-icon{width:48px;height:48px;border-radius:12px;background:rgba(124,58,237,.15);display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:var(--primary-light);flex-shrink:0;}

/* FOOTER */
footer{background:var(--dark);border-top:1px solid var(--border);padding:60px 0 30px;}
.footer-brand{font-size:1.4rem;font-weight:800;background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.footer-links a{color:var(--muted);text-decoration:none;display:block;padding:4px 0;font-size:.95rem;transition:.2s;}
.footer-links a:hover{color:var(--primary-light);}
.social-btn{width:40px;height:40px;border-radius:10px;background:var(--card);border:1px solid var(--border);display:inline-flex;align-items:center;justify-content:center;color:var(--muted);text-decoration:none;transition:.3s;margin-right:8px;}
.social-btn:hover{background:var(--primary);border-color:var(--primary);color:#fff;transform:translateY(-3px);}

/* ANIMATIONS */
.fade-up{opacity:0;transform:translateY(40px);transition:opacity .6s ease,transform .6s ease;}
.fade-up.visible{opacity:1;transform:translateY(0);}

/* MOBILE */
@media(max-width:768px){
  .hero{padding:100px 0 60px;}
  .hero-stats{gap:24px;}
  .floating-card{display:none;}
  .process-step{flex-direction:column;gap:12px;}
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">⚡ Vee Innovate</a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <i class="fa fa-bars text-white"></i>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-center gap-1">
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#process">Process</a></li>
        <li class="nav-item"><a class="nav-link" href="#casestudies">Case Studies</a></li>
        <li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="#pricing">Pricing</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        <li class="nav-item ms-2"><a class="nav-link btn-nav" href="#contact">Get Started</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 fade-up">
        <div class="badge-pill"><i class="fa fa-rocket"></i> India's SaaS Growth Partner</div>
        <h1>We Build <span class="gradient-text">SaaS Products</span> That Scale Businesses</h1>
        <p class="mt-4">Helping businesses & creators grow using automation, systems, and software — from idea to scalable product.</p>
        <div class="d-flex flex-wrap gap-3 mt-5">
          <a href="#contact" class="btn-primary-custom"><i class="fa fa-rocket"></i> Get Started</a>
          <a href="#contact" class="btn-outline-custom"><i class="fa fa-calendar"></i> Book Demo</a>
        </div>
        <div class="hero-stats">
          <div class="stat"><h3>2+</h3><p>Live Projects</p></div>
          <div class="stat"><h3>3+</h3><p>SaaS Tools</p></div>
          <div class="stat"><h3>100%</h3><p>Client Satisfaction</p></div>
        </div>
      </div>
      <div class="col-lg-6 fade-up hero-visual">
        <div class="hero-card hero-card-main">
          <div class="code-window">
            <div class="mb-3">
              <span class="code-dot dot-red"></span>
              <span class="code-dot dot-yellow"></span>
              <span class="code-dot dot-green"></span>
              <span class="ms-2 code-muted" style="font-size:.75rem;">vee-saas-engine.js</span>
            </div>
            <div><span class="code-purple">const</span> <span class="code-cyan">VeeInnovate</span> = {</div>
            <div>&nbsp;&nbsp;<span class="code-green">mission:</span> <span style="color:#FCA5A5">"Scale Real Businesses"</span>,</div>
            <div>&nbsp;&nbsp;<span class="code-green">approach:</span> [<span style="color:#FCA5A5">"Solve"</span>, <span style="color:#FCA5A5">"Build"</span>, <span style="color:#FCA5A5">"Scale"</span>],</div>
            <div>&nbsp;&nbsp;<span class="code-green">products:</span> <span class="code-purple">await</span> buildSaaS(),</div>
            <div>&nbsp;&nbsp;<span class="code-green">revenue:</span> <span style="color:#FCA5A5">"₹subscription"</span></div>
            <div>};</div>
            <div class="mt-2"><span class="code-muted">// 🚀 Deploying your growth system...</span></div>
            <div class="mt-1" style="color:#6EE7B7">✓ System Online — Ready to Scale</div>
          </div>
        </div>
        <div class="floating-card c1"><span style="color:#6EE7B7">●</span> New Signup — SatyamTrip.com</div>
        <div class="floating-card c2"><i class="fa fa-chart-line" style="color:var(--accent)"></i> Revenue +340% MoM</div>
        <div class="floating-card c3"><i class="fa fa-robot" style="color:var(--primary-light)"></i> AI Upskilled Live</div>
      </div>
    </div>
  </div>
</section>

<!-- WHAT WE DO -->
<section id="services" class="services-bg">
  <div class="container">
    <div class="text-center mb-5 fade-up">
      <div class="section-tag"><i class="fa fa-cubes"></i> What We Do</div>
      <h2 class="section-title">Built to <span class="gradient-text">Solve, Scale & Automate</span></h2>
      <p class="section-sub mx-auto mt-3">We don't just build — we run and scale businesses through systems, software, and strategy.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="service-card">
          <div class="service-icon" style="background:rgba(124,58,237,.15);color:var(--primary-light)"><i class="fa fa-box"></i></div>
          <h4>SaaS Products</h4>
          <p>We turn real business problems into scalable, subscription-based software tools.</p>
          <ul><li>CRM & Automation</li><li>Booking Systems</li><li>AI-Powered Tools</li><li>Creator Growth Tools</li></ul>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="service-card">
          <div class="service-icon" style="background:rgba(6,182,212,.15);color:var(--accent)"><i class="fa fa-gears"></i></div>
          <h4>Operations Management</h4>
          <p>Full-stack operations setup so your business runs on autopilot.</p>
          <ul><li>Process Automation</li><li>Growth Funnels</li><li>Social Media Ops</li><li>Retainer Plans</li></ul>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="service-card">
          <div class="service-icon" style="background:rgba(16,185,129,.15);color:#6EE7B7"><i class="fa fa-code"></i></div>
          <h4>Web Development</h4>
          <p>High-performance websites, dashboards, and web apps built to convert.</p>
          <ul><li>Landing Pages</li><li>Client Dashboards</li><li>E-commerce Stores</li><li>API Integration</li></ul>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="service-card">
          <div class="service-icon" style="background:rgba(245,158,11,.15);color:#FCD34D"><i class="fa fa-video"></i></div>
          <h4>Creator Growth</h4>
          <p>Strategy, content, and monetization systems for YouTubers, coaches & influencers.</p>
          <ul><li>Content Strategy</li><li>Caption & Script AI</li><li>Funnel Building</li><li>Monetization Setup</li></ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PROCESS -->
<section id="process">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 fade-up">
        <div class="section-tag"><i class="fa fa-diagram-project"></i> Our Process</div>
        <h2 class="section-title mb-4">How We <span class="gradient-text">Build & Scale</span></h2>
        <div class="process-step">
          <div class="step-connector"></div>
          <div class="step-num">01</div>
          <div class="step-content">
            <h4>Work With Real Clients</h4>
            <p style="color:var(--muted)">We embed with businesses, understand their day-to-day pain points and real operational challenges.</p>
          </div>
        </div>
        <div class="process-step">
          <div class="step-connector"></div>
          <div class="step-num">02</div>
          <div class="step-content">
            <h4>Solve Real Problems</h4>
            <p style="color:var(--muted)">We craft targeted solutions — automation, workflows, or tools — that fix the exact bottleneck.</p>
          </div>
        </div>
        <div class="process-step">
          <div class="step-connector"></div>
          <div class="step-num">03</div>
          <div class="step-content">
            <h4>Build Scalable Systems</h4>
            <p style="color:var(--muted)">The solution becomes a repeatable, documented system that can run without constant intervention.</p>
          </div>
        </div>
        <div class="process-step">
          <div class="step-num">04</div>
          <div class="step-content">
            <h4>Convert Into SaaS</h4>
            <p style="color:var(--muted)">We productize the system into a SaaS tool — sell it on subscription and scale to thousands of users.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6 fade-up">
        <div class="process-visual">
          <h5 class="fw-700 mb-4" style="font-weight:700">🔥 The Vee Innovate Engine</h5>
          <div class="d-flex flex-column gap-3">
            <div style="background:rgba(124,58,237,.1);border:1px solid rgba(124,58,237,.3);border-radius:14px;padding:18px;">
              <div class="d-flex align-items-center gap-3 mb-2">
                <span style="font-size:1.5rem">🏢</span>
                <strong>Client Problem</strong>
              </div>
              <p style="color:var(--muted);font-size:.88rem;margin:0">"We need to automate our lead follow-ups & booking"</p>
            </div>
            <div style="text-align:center;color:var(--primary-light);font-size:1.2rem">↓ Vee Innovate Builds ↓</div>
            <div style="background:rgba(6,182,212,.1);border:1px solid rgba(6,182,212,.3);border-radius:14px;padding:18px;">
              <div class="d-flex align-items-center gap-3 mb-2">
                <span style="font-size:1.5rem">⚙️</span>
                <strong>System Built</strong>
              </div>
              <p style="color:var(--muted);font-size:.88rem;margin:0">CRM + Automated follow-up + Booking integration deployed</p>
            </div>
            <div style="text-align:center;color:var(--accent);font-size:1.2rem">↓ Productized Into ↓</div>
            <div style="background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.3);border-radius:14px;padding:18px;">
              <div class="d-flex align-items-center gap-3 mb-2">
                <span style="font-size:1.5rem">🚀</span>
                <strong>SaaS Product @ ₹999/mo</strong>
              </div>
              <p style="color:var(--muted);font-size:.88rem;margin:0">Sold to 500+ businesses → Recurring Revenue Engine</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CASE STUDIES -->
<section id="casestudies" class="case-bg">
  <div class="container">
    <div class="text-center mb-5 fade-up">
      <div class="section-tag"><i class="fa fa-trophy"></i> Case Studies</div>
      <h2 class="section-title">Real Clients, <span class="gradient-text">Real Results</span></h2>
      <p class="section-sub mx-auto mt-3">These aren't mock-ups — these are businesses we actively work with and scale.</p>
    </div>
    <div class="row g-4">
      <div class="col-lg-6 fade-up">
        <div class="case-card">
          <div class="case-logo">AI</div>
          <h3>AI Upskilled</h3>
          <p style="color:var(--primary-light);font-size:.9rem;font-weight:600;margin-bottom:12px">EdTech / AI Training Platform</p>
          <div class="mb-4">
            <p style="color:var(--muted);font-size:.95rem;line-height:1.7"><strong style="color:var(--text)">Problem:</strong> AI learning community with no structured system — scattered content, zero monetization, no growth funnel.</p>
            <p style="color:var(--muted);font-size:.95rem;line-height:1.7;margin-top:10px"><strong style="color:var(--text)">Solution:</strong> Built complete operations system — content pipeline, automation workflows, funnel pages, and AI tools for learners.</p>
          </div>
          <div>
            <span class="result-pill"><i class="fa fa-arrow-trend-up"></i> 3x Audience Growth</span>
            <span class="result-pill"><i class="fa fa-bolt"></i> Full Ops Automated</span>
            <span class="result-pill"><i class="fa fa-star"></i> Active Community</span>
          </div>
        </div>
      </div>
      <div class="col-lg-6 fade-up">
        <div class="case-card">
          <div class="case-logo" style="background:linear-gradient(135deg,#06B6D4,#3B82F6)">ST</div>
          <h3>SatyamTrip.com</h3>
          <p style="color:var(--accent);font-size:.9rem;font-weight:600;margin-bottom:12px">Travel & Tourism / Booking Platform</p>
          <div class="mb-4">
            <p style="color:var(--muted);font-size:.95rem;line-height:1.7"><strong style="color:var(--text)">Problem:</strong> Travel business running entirely on WhatsApp — no online presence, no booking system, losing leads daily.</p>
            <p style="color:var(--muted);font-size:.95rem;line-height:1.7;margin-top:10px"><strong style="color:var(--text)">Solution:</strong> Designed and deployed full travel website with booking integration, lead capture funnels, and automated follow-up system.</p>
          </div>
          <div>
            <span class="result-pill"><i class="fa fa-globe"></i> Full Web Presence</span>
            <span class="result-pill"><i class="fa fa-calendar-check"></i> Online Bookings Live</span>
            <span class="result-pill"><i class="fa fa-users"></i> Lead Gen Active</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SAAS PRODUCTS -->
<section id="products">
  <div class="container">
    <div class="text-center mb-5 fade-up">
      <div class="section-tag"><i class="fa fa-layer-group"></i> SaaS Products</div>
      <h2 class="section-title">Our <span class="gradient-text">Product Suite</span></h2>
      <p class="section-sub mx-auto mt-3">Built from real problems. Sold on subscription. Scaled to thousands.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="product-card">
          <span class="soon-badge">Coming Soon</span>
          <div class="product-icon">🤖</div>
          <h4>Business CRM Lite</h4>
          <p>Smart lead management, follow-up automation, and pipeline tracking for small businesses.</p>
          <div><span class="feature-tag">Leads</span><span class="feature-tag">Follow-ups</span><span class="feature-tag">Pipeline</span></div>
          <div class="mt-3" style="color:var(--primary-light);font-weight:700">From ₹499/mo</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="product-card">
          <span class="soon-badge">Coming Soon</span>
          <div class="product-icon">📅</div>
          <h4>Smart Booking System</h4>
          <p>Appointment scheduling, payment collection, and automated reminders in one tool.</p>
          <div><span class="feature-tag">Scheduling</span><span class="feature-tag">Payments</span><span class="feature-tag">Razorpay</span></div>
          <div class="mt-3" style="color:var(--primary-light);font-weight:700">From ₹499/mo</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="product-card">
          <span class="soon-badge">Coming Soon</span>
          <div class="product-icon">🎥</div>
          <h4>Creator Growth Tool</h4>
          <p>AI-powered content ideas, caption generator, and growth analytics for creators.</p>
          <div><span class="feature-tag">AI Captions</span><span class="feature-tag">Ideas</span><span class="feature-tag">Analytics</span></div>
          <div class="mt-3" style="color:var(--primary-light);font-weight:700">From ₹999/mo</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 fade-up">
        <div class="product-card">
          <span class="soon-badge">Beta</span>
          <div class="product-icon">✨</div>
          <h4>AI Tools Suite</h4>
          <p>Collection of AI-powered productivity tools for businesses, coaches, and startups.</p>
          <div><span class="feature-tag">GPT-Powered</span><span class="feature-tag">Automation</span><span class="feature-tag">API</span></div>
          <div class="mt-3" style="color:var(--primary-light);font-weight:700">From ₹999/mo</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PRICING -->
<section id="pricing" class="pricing-bg">
  <div class="container">
    <div class="text-center mb-5 fade-up">
      <div class="section-tag"><i class="fa fa-tag"></i> Pricing</div>
      <h2 class="section-title">Simple, <span class="gradient-text">Transparent Pricing</span></h2>
      <p class="section-sub mx-auto mt-3">No hidden fees. Cancel anytime. Scale as you grow.</p>
    </div>
    <div class="row g-4 justify-content-center">
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="price-card">
          <h3>Starter</h3>
          <p style="color:var(--muted);font-size:.9rem;margin-bottom:20px">For solopreneurs & creators</p>
          <div class="price-amount gradient-text">₹499<span>/mo</span></div>
          <ul>
            <li><i class="fa fa-check"></i> 1 SaaS Tool Access</li>
            <li><i class="fa fa-check"></i> Basic Automation</li>
            <li><i class="fa fa-check"></i> Email Support</li>
            <li><i class="fa fa-check"></i> 500 AI Credits/mo</li>
            <li style="color:var(--border)"><i class="fa fa-times"></i> Operations Management</li>
          </ul>
          <a href="#contact" class="btn-outline-custom w-100 justify-content-center">Get Started</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="price-card featured">
          <div class="popular-badge">🔥 Most Popular</div>
          <h3>Growth</h3>
          <p style="color:var(--muted);font-size:.9rem;margin-bottom:20px">For startups & small businesses</p>
          <div class="price-amount gradient-text">₹999<span>/mo</span></div>
          <ul>
            <li><i class="fa fa-check"></i> 3 SaaS Tools Access</li>
            <li><i class="fa fa-check"></i> Advanced Automation</li>
            <li><i class="fa fa-check"></i> Priority Support</li>
            <li><i class="fa fa-check"></i> 2000 AI Credits/mo</li>
            <li><i class="fa fa-check"></i> Basic Ops Management</li>
          </ul>
          <a href="#contact" class="btn-primary-custom w-100 justify-content-center">Get Started</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="price-card">
          <h3>Scale</h3>
          <p style="color:var(--muted);font-size:.9rem;margin-bottom:20px">For growing teams & brands</p>
          <div class="price-amount gradient-text">₹1999<span>/mo</span></div>
          <ul>
            <li><i class="fa fa-check"></i> All SaaS Tools</li>
            <li><i class="fa fa-check"></i> Full Automation Suite</li>
            <li><i class="fa fa-check"></i> Dedicated Manager</li>
            <li><i class="fa fa-check"></i> Unlimited AI Credits</li>
            <li><i class="fa fa-check"></i> Full Ops Management</li>
          </ul>
          <a href="#contact" class="btn-outline-custom w-100 justify-content-center">Get Started</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section id="testimonials">
  <div class="container">
    <div class="text-center mb-5 fade-up">
      <div class="section-tag"><i class="fa fa-quote-left"></i> Testimonials</div>
      <h2 class="section-title">What Our <span class="gradient-text">Clients Say</span></h2>
    </div>
    <div class="row g-4">
      <div class="col-md-4 fade-up">
        <div class="testi-card">
          <div class="stars">★★★★★</div>
          <p>"Vee Innovate completely transformed how AI Upskilled operates. From zero systems to full automation — in weeks."</p>
          <div class="d-flex align-items-center gap-3">
            <div class="testi-avatar">A</div>
            <div><strong>Aditya S.</strong><br><small style="color:var(--muted)">AI Upskilled</small></div>
          </div>
        </div>
      </div>
      <div class="col-md-4 fade-up">
        <div class="testi-card">
          <div class="stars">★★★★★</div>
          <p>"Our travel business was running on WhatsApp chaos. Vee Innovate gave us a proper website, booking system, and lead funnel."</p>
          <div class="d-flex align-items-center gap-3">
            <div class="testi-avatar" style="background:linear-gradient(135deg,#06B6D4,#3B82F6)">S</div>
            <div><strong>Satyam K.</strong><br><small style="color:var(--muted)">SatyamTrip.com</small></div>
          </div>
        </div>
      </div>
      <div class="col-md-4 fade-up">
        <div class="testi-card">
          <div class="stars">★★★★★</div>
          <p>"The CRM tool they built for us saves 3 hours daily. Now we're waiting for the SaaS version to launch so we can scale it!"</p>
          <div class="d-flex align-items-center gap-3">
            <div class="testi-avatar" style="background:linear-gradient(135deg,#F59E0B,#EF4444)">R</div>
            <div><strong>Riya M.</strong><br><small style="color:var(--muted)">E-commerce Founder</small></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container">
    <div class="cta-box fade-up">
      <div class="section-tag mx-auto" style="width:fit-content"><i class="fa fa-bolt"></i> Ready to Scale?</div>
      <h2 class="section-title mt-3">Let's Build <span class="gradient-text">Your System</span></h2>
      <p class="section-sub mx-auto mt-3">Whether you need a SaaS product, automation system, or a full growth partner — we've got you.</p>
      <div class="d-flex flex-wrap justify-content-center gap-3 mt-5">
        <a href="#contact" class="btn-primary-custom"><i class="fa fa-rocket"></i> Start Your Project</a>
        <a href="https://wa.me/message/TCJ577YKO3C6D1" class="btn-outline-custom"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<!-- PHP Note: This form should POST to contact.php which saves to MySQL leads table -->
<section id="contact">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5 fade-up">
        <div class="section-tag"><i class="fa fa-envelope"></i> Contact</div>
        <h2 class="section-title">Get In <span class="gradient-text">Touch</span></h2>
        <p style="color:var(--muted);margin:16px 0 32px;line-height:1.7">Have a project idea or want to explore how Vee Innovate can scale your business? Let's talk.</p>
        <div class="contact-info-item"> 
          <div class="contact-icon"><i class="fa fa-envelope"></i></div>
          <div><strong>Email</strong><br><span style="color:var(--muted)"><a href="mailto:info@veeinnovate.com?subject=Inquiry&body=Hello, I want to know more about your services">info@veeinnovate.com</span></a></div>
        </div>
        <div class="contact-info-item"><a href="https://wa.me/message/TCJ577YKO3C6D1">
          <div class="contact-icon"><i class="fab fa-whatsapp"></i></div>
          <div><strong>WhatsApp</strong><br><span style="color:var(--muted)">+91 8303779003</span></a></div>
        </div>
        <div class="contact-info-item">
          <div class="contact-icon"><i class="fa fa-location-dot"></i></div>
          <div><strong>Location</strong><br><span style="color:var(--muted)">India 🇮🇳 — Remote-First</span></div>
        </div>
      </div>
      <div class="col-lg-7 fade-up">
        <!-- PHP: action="contact.php" method="POST" — saves to MySQL `leads` table -->
        <div class="contact-form">
          <div class="row g-3">
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="Your Name" id="lead_name">
            </div>
            <div class="col-md-6">
              <input type="email" class="form-control" placeholder="Email Address" id="lead_email">
            </div>
            <div class="col-12">
              <input type="text" class="form-control" placeholder="Business / Brand Name" id="lead_brand">
            </div>
            <div class="col-12">
              <select class="form-select" id="lead_service">
                <option value="" disabled selected>What do you need?</option>
                <option>SaaS Product Development</option>
                <option>Operations Management</option>
                <option>Web Development</option>
                <option>Creator Growth</option>
                <option>Just Exploring</option>
              </select>
            </div>
            <div class="col-12">
              <textarea class="form-control" rows="4" placeholder="Tell us about your project or idea..." id="lead_message"></textarea>
            </div>
            <div class="col-12">
              <button class="btn-primary-custom w-100 justify-content-center" id="submitBtn" onclick="submitForm()">
                <i class="fa fa-paper-plane"></i> Send Message
              </button>
            </div>
            <div id="form-msg" class="col-12" style="display:none"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="row g-4 mb-5">
      <div class="col-lg-4">
        <div class="footer-brand mb-3">⚡ Vee Innovate</div>
        <p style="color:var(--muted);font-size:.95rem;line-height:1.7;max-width:320px">We build SaaS products by solving real business problems — and help you scale with them.</p>
        <div class="mt-4">
          <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-btn"><i class="fab fa-youtube"></i></a>
          <a href="#" class="social-btn"><i class="fab fa-linkedin"></i></a>
          <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <h6 style="font-weight:700;margin-bottom:16px">Company</h6>
        <div class="footer-links">
          <a href="#">About</a><a href="#services">Services</a><a href="#casestudies">Case Studies</a><a href="#contact">Contact</a>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <h6 style="font-weight:700;margin-bottom:16px">Products</h6>
        <div class="footer-links">
          <a href="#">CRM Lite</a><a href="#">Booking Tool</a><a href="#">Creator Growth</a><a href="#">AI Suite</a>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <h6 style="font-weight:700;margin-bottom:16px">Legal</h6>
        <div class="footer-links">
          <a href="#">Privacy Policy</a><a href="#">Terms of Use</a><a href="#">Refund Policy</a>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <h6 style="font-weight:700;margin-bottom:16px">Reach Us</h6>
        <div class="footer-links">
          <a href="#">WhatsApp</a><a href="#">Email</a><a href="#">Instagram DM</a>
        </div>
      </div>
    </div>
    <div style="border-top:1px solid var(--border);padding-top:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
      <p style="color:var(--muted);font-size:.9rem;margin:0">© 2025 Vee Innovate. Built with 🔥 in India.</p>
      <p style="color:var(--muted);font-size:.9rem;margin:0">Powered by Vee Innovate Technologies</p>
    </div>
  </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
  // Scroll fade-up animation
  function checkFade(){
    $('.fade-up').each(function(){
      var top=$(this).offset().top,scroll=$(window).scrollTop()+$(window).height()-80;
      if(scroll>top)$(this).addClass('visible');
    });
  }
  checkFade();
  $(window).on('scroll',checkFade);

  // Navbar scroll effect
  $(window).on('scroll',function(){
    if($(this).scrollTop()>50){
      $('.navbar').css('padding','10px 0');
    }else{
      $('.navbar').css('padding','16px 0');
    }
  });

  // Smooth scroll for nav links
  $('a[href^="#"]').on('click',function(e){
    var target=$(this.getAttribute('href'));
    if(target.length){
      e.preventDefault();
      $('html,body').animate({scrollTop:target.offset().top-70},600,'swing');
    }
  });

  // Navbar collapse on link click (mobile)
  $('.nav-link').on('click',function(){
    if($('.navbar-toggler').is(':visible')){
      $('.navbar-collapse').collapse('hide');
    }
  });

  // Counter animation
  function animateCounter($el,target){
    $({val:0}).animate({val:target},{duration:1500,easing:'swing',step:function(){
      $el.text(Math.ceil(this.val)+(target===100?'%':'+'));
    }});
  }
  var counted=false;
  $(window).on('scroll',function(){
    if(!counted&&$('.hero-stats').length&&$(window).scrollTop()+$(window).height()>$('.hero-stats').offset().top){
      counted=true;
      animateCounter($('.stat:nth-child(1) h3'),2);
      animateCounter($('.stat:nth-child(2) h3'),3);
      animateCounter($('.stat:nth-child(3) h3'),100);
    }
  });
});

// Form handler — POST to contact.php → saves to MySQL leads + messages tables
function submitForm(){
  var name=$('#lead_name').val().trim();
  var email=$('#lead_email').val().trim();
  var service=$('#lead_service').val();
  var brand=$('#lead_brand').val().trim();
  var msg=$('#lead_message').val().trim();

  // Validation
  if(!name||!email||!service){
    $('#form-msg').show().html('<div class="alert" style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#FCA5A5;border-radius:10px;padding:12px 16px;">⚠️ Please fill in your name, email and select a service.</div>');
    return;
  }

  $('#submitBtn').prop('disabled',true).html('<i class="fa fa-spinner fa-spin"></i> Sending...');
  $('#form-msg').hide();

  // REAL POST to contact.php
  $.ajax({
    url: 'contact.php',
    type: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({name:name, email:email, brand:brand, service:service, message:msg}),
    dataType: 'json',
    success: function(res){
      if(res.success){
        $('#submitBtn').html('<i class="fa fa-check"></i> Message Sent!');
        $('#form-msg').show().html('<div class="alert" style="background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.3);color:#6EE7B7;border-radius:10px;padding:12px 16px;">✅ '+res.message+'</div>');
        $('#lead_name,#lead_email,#lead_brand,#lead_message').val('');
        $('#lead_service').val('');
      } else {
        $('#submitBtn').prop('disabled',false).html('<i class="fa fa-paper-plane"></i> Send Message');
        $('#form-msg').show().html('<div class="alert" style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#FCA5A5;border-radius:10px;padding:12px 16px;">⚠️ '+res.message+'</div>');
      }
    },
    error: function(xhr){
      $('#submitBtn').prop('disabled',false).html('<i class="fa fa-paper-plane"></i> Send Message');
      var errMsg='Server error. Please try again or contact us on WhatsApp.';
      try{ var r=JSON.parse(xhr.responseText); if(r.message) errMsg=r.message; }catch(e){}
      $('#form-msg').show().html('<div class="alert" style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#FCA5A5;border-radius:10px;padding:12px 16px;">❌ '+errMsg+'</div>');
    }
  });
}
</script>
</body>
</html>
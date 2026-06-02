<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UniformPro – School Uniforms & Custom Apparel</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&family=Bebas+Neue&display=swap" rel="stylesheet">
<style>
  :root {
    --navy: #0a1628;
    --navy-mid: #112240;
    --navy-light: #1a3560;
    --accent: #2563eb;
    --accent-bright: #3b82f6;
    --gold: #f59e0b;
    --white: #ffffff;
    --off-white: #f0f4ff;
    --glass: rgba(255,255,255,0.07);
    --glass-border: rgba(255,255,255,0.13);
    --text-muted: rgba(255,255,255,0.55);
    --radius: 16px;
    --radius-sm: 8px;
    --shadow: 0 24px 64px rgba(0,0,0,0.4);
  }
  *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
  html{scroll-behavior:smooth}
  body{font-family:'DM Sans',sans-serif;background:var(--navy);color:var(--white);overflow-x:hidden}

  /* SCROLLBAR */
  ::-webkit-scrollbar{width:6px}
  ::-webkit-scrollbar-track{background:var(--navy)}
  ::-webkit-scrollbar-thumb{background:var(--accent);border-radius:3px}

  /* NAV */
  nav{position:fixed;top:0;left:0;width:100%;z-index:1000;padding:18px 5%;display:flex;align-items:center;justify-content:space-between;backdrop-filter:blur(20px);background:rgba(10,22,40,0.85);border-bottom:1px solid var(--glass-border);transition:all .3s}
  .logo{font-family:'Bebas Neue',sans-serif;font-size:1.8rem;letter-spacing:3px;background:linear-gradient(135deg,var(--white),var(--accent-bright));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
  .logo span{color:var(--gold);-webkit-text-fill-color:var(--gold)}
  .nav-links{display:flex;gap:32px;list-style:none}
  .nav-links a{color:var(--text-muted);text-decoration:none;font-size:.9rem;font-weight:500;transition:color .2s;letter-spacing:.5px}
  .nav-links a:hover{color:var(--white)}
  .nav-cta{background:linear-gradient(135deg,var(--accent),#1d4ed8);color:#fff;border:none;padding:10px 24px;border-radius:50px;font-size:.85rem;font-weight:600;cursor:pointer;transition:all .3s;letter-spacing:.5px}
  .nav-cta:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(37,99,235,.5)}
  .hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer}
  .hamburger span{width:24px;height:2px;background:#fff;border-radius:2px;transition:all .3s}

  /* HERO */
  #hero{min-height:100vh;display:flex;align-items:center;position:relative;overflow:hidden;padding:120px 5% 60px}
  .hero-bg{position:absolute;inset:0;background:radial-gradient(ellipse 80% 60% at 60% 50%, rgba(37,99,235,.18) 0%, transparent 70%),linear-gradient(135deg,var(--navy) 0%,var(--navy-mid) 100%)}
  .hero-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(37,99,235,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(37,99,235,.05) 1px,transparent 1px);background-size:60px 60px;animation:gridShift 20s linear infinite}
  @keyframes gridShift{0%{transform:translateY(0)}100%{transform:translateY(60px)}}
  .hero-orbs{position:absolute;inset:0;pointer-events:none}
  .orb{position:absolute;border-radius:50%;filter:blur(80px);animation:orbFloat 8s ease-in-out infinite}
  .orb1{width:400px;height:400px;background:rgba(37,99,235,.2);top:-10%;right:10%;animation-delay:0s}
  .orb2{width:300px;height:300px;background:rgba(245,158,11,.1);bottom:10%;left:5%;animation-delay:3s}
  .orb3{width:200px;height:200px;background:rgba(59,130,246,.15);top:40%;right:30%;animation-delay:5s}
  @keyframes orbFloat{0%,100%{transform:translateY(0) scale(1)}50%{transform:translateY(-30px) scale(1.05)}}
  .hero-content{position:relative;z-index:2;max-width:680px}
  .hero-badge{display:inline-flex;align-items:center;gap:8px;background:var(--glass);border:1px solid var(--glass-border);padding:6px 16px;border-radius:50px;font-size:.78rem;color:var(--accent-bright);font-weight:600;letter-spacing:1px;text-transform:uppercase;margin-bottom:24px;animation:fadeUp .8s ease both}
  .hero-badge::before{content:'';width:6px;height:6px;background:var(--accent-bright);border-radius:50%;animation:pulse 2s infinite}
  @keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.5;transform:scale(1.5)}}
  h1{font-family:'Playfair Display',serif;font-size:clamp(2.8rem,6vw,5rem);font-weight:900;line-height:1.05;margin-bottom:20px;animation:fadeUp .8s .1s ease both}
  h1 .line2{display:block;background:linear-gradient(135deg,var(--accent-bright),var(--gold));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
  .hero-sub{font-size:1.05rem;color:var(--text-muted);line-height:1.7;margin-bottom:36px;max-width:520px;animation:fadeUp .8s .2s ease both}
  .hero-btns{display:flex;gap:16px;flex-wrap:wrap;animation:fadeUp .8s .3s ease both}
  .btn-primary{background:linear-gradient(135deg,var(--accent),#1d4ed8);color:#fff;border:none;padding:14px 32px;border-radius:50px;font-size:.95rem;font-weight:600;cursor:pointer;transition:all .3s;display:flex;align-items:center;gap:8px}
  .btn-primary:hover{transform:translateY(-3px);box-shadow:0 16px 40px rgba(37,99,235,.5)}
  .btn-ghost{background:transparent;color:#fff;border:1px solid var(--glass-border);padding:14px 32px;border-radius:50px;font-size:.95rem;font-weight:500;cursor:pointer;transition:all .3s;display:flex;align-items:center;gap:8px}
  .btn-ghost:hover{border-color:var(--accent-bright);color:var(--accent-bright);transform:translateY(-3px)}
  .hero-stats{display:flex;gap:40px;margin-top:56px;animation:fadeUp .8s .4s ease both}
  .stat-item{text-align:center}
  .stat-num{font-family:'Bebas Neue',sans-serif;font-size:2.2rem;letter-spacing:2px;background:linear-gradient(135deg,var(--white),var(--accent-bright));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
  .stat-label{font-size:.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px}
  .hero-visual{position:absolute;right:5%;top:50%;transform:translateY(-50%);width:42%;max-width:580px;animation:fadeUp .8s .2s ease both}
  .hero-card-stack{position:relative;height:500px}
  .hero-card{position:absolute;background:var(--glass);backdrop-filter:blur(20px);border:1px solid var(--glass-border);border-radius:24px;overflow:hidden;transition:all .3s}
  .hero-card.main{width:280px;height:360px;top:20px;right:60px;box-shadow:var(--shadow)}
  .hero-card.secondary{width:220px;height:280px;top:180px;right:0;animation:cardFloat 6s ease-in-out infinite}
  .hero-card.accent-card{width:180px;height:140px;top:0;right:0;animation:cardFloat 6s 2s ease-in-out infinite}
  @keyframes cardFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-12px)}}
  .card-img{width:100%;height:70%;object-fit:cover;background:linear-gradient(135deg,var(--navy-light),var(--accent))}
  .card-img-placeholder{width:100%;height:70%;display:flex;align-items:center;justify-content:center;font-size:3rem}
  .card-info{padding:14px}
  .card-title{font-size:.85rem;font-weight:600;margin-bottom:4px}
  .card-price{font-size:.8rem;color:var(--accent-bright);font-weight:600}
  @keyframes fadeUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}

  /* SECTIONS */
  section{padding:100px 5%}
  .section-label{font-size:.78rem;text-transform:uppercase;letter-spacing:3px;color:var(--accent-bright);font-weight:600;margin-bottom:12px}
  .section-title{font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3rem);font-weight:700;line-height:1.15;margin-bottom:16px}
  .section-sub{color:var(--text-muted);font-size:1rem;line-height:1.7;max-width:560px}
  .section-header{margin-bottom:60px}
  .section-header.center{text-align:center;display:flex;flex-direction:column;align-items:center}

  /* CATEGORIES */
  #categories{background:var(--navy-mid)}
  .cat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:24px}
  .cat-card{position:relative;border-radius:var(--radius);overflow:hidden;cursor:pointer;transition:all .4s;border:1px solid var(--glass-border);background:var(--glass)}
  .cat-card:hover{transform:translateY(-8px);box-shadow:0 32px 64px rgba(0,0,0,.4);border-color:var(--accent)}
  .cat-icon-bg{height:220px;display:flex;align-items:center;justify-content:center;font-size:5rem;position:relative;overflow:hidden}
  .cat-card:nth-child(1) .cat-icon-bg{background:linear-gradient(135deg,#1a3560,#2563eb)}
  .cat-card:nth-child(2) .cat-icon-bg{background:linear-gradient(135deg,#1e3a5f,#0ea5e9)}
  .cat-card:nth-child(3) .cat-icon-bg{background:linear-gradient(135deg,#1f2d4a,#7c3aed)}
  .cat-card:nth-child(4) .cat-icon-bg{background:linear-gradient(135deg,#1a3040,#0891b2)}
  .cat-icon-bg::after{content:'';position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.4),transparent)}
  .cat-body{padding:20px}
  .cat-name{font-weight:700;font-size:1.05rem;margin-bottom:6px}
  .cat-desc{font-size:.82rem;color:var(--text-muted);line-height:1.5}
  .cat-arrow{position:absolute;top:16px;right:16px;width:36px;height:36px;background:var(--glass);border:1px solid var(--glass-border);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1rem;transition:all .3s}
  .cat-card:hover .cat-arrow{background:var(--accent);border-color:var(--accent);transform:rotate(45deg)}

  /* PRODUCTS */
  #products{background:var(--navy)}
  .prod-tabs{display:flex;gap:8px;margin-bottom:48px;flex-wrap:wrap}
  .prod-tab{padding:10px 24px;border-radius:50px;font-size:.85rem;font-weight:600;cursor:pointer;transition:all .3s;border:1px solid var(--glass-border);background:transparent;color:var(--text-muted)}
  .prod-tab.active,.prod-tab:hover{background:var(--accent);color:#fff;border-color:var(--accent)}
  .prod-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:28px}
  .prod-card{background:var(--glass);border:1px solid var(--glass-border);border-radius:var(--radius);overflow:hidden;cursor:pointer;transition:all .4s;position:relative;group:true}
  .prod-card:hover{transform:translateY(-6px);box-shadow:0 24px 48px rgba(0,0,0,.4);border-color:rgba(37,99,235,.4)}
  .prod-img{height:260px;display:flex;align-items:center;justify-content:center;font-size:4rem;position:relative;overflow:hidden}
  .prod-card:nth-child(1) .prod-img{background:linear-gradient(135deg,#0f2040,#1e4080)}
  .prod-card:nth-child(2) .prod-img{background:linear-gradient(135deg,#0f3050,#0e6ea6)}
  .prod-card:nth-child(3) .prod-img{background:linear-gradient(135deg,#1a1040,#4c1d95)}
  .prod-card:nth-child(4) .prod-img{background:linear-gradient(135deg,#0a2030,#155e75)}
  .prod-card:nth-child(5) .prod-img{background:linear-gradient(135deg,#1f2820,#166534)}
  .prod-card:nth-child(6) .prod-img{background:linear-gradient(135deg,#301010,#7f1d1d)}
  .prod-badge{position:absolute;top:12px;left:12px;background:var(--gold);color:var(--navy);font-size:.7rem;font-weight:700;padding:4px 10px;border-radius:50px;text-transform:uppercase;letter-spacing:.5px}
  .prod-badge.new{background:var(--accent-bright)}
  .prod-badge.new{color:#fff}
  .prod-wishlist{position:absolute;top:12px;right:12px;width:36px;height:36px;background:rgba(0,0,0,.4);backdrop-filter:blur(8px);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1rem;cursor:pointer;transition:all .3s;border:1px solid var(--glass-border)}
  .prod-wishlist:hover{background:rgba(239,68,68,.3);border-color:rgba(239,68,68,.5)}
  .prod-body{padding:20px}
  .prod-name{font-weight:600;font-size:.95rem;margin-bottom:6px}
  .prod-cat{font-size:.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px}
  .prod-footer{display:flex;align-items:center;justify-content:space-between}
  .prod-price{font-family:'Bebas Neue',sans-serif;font-size:1.4rem;letter-spacing:1px;color:var(--accent-bright)}
  .prod-price span{font-family:'DM Sans',sans-serif;font-size:.75rem;color:var(--text-muted);font-weight:400;margin-left:4px}
  .prod-btn{width:36px;height:36px;background:linear-gradient(135deg,var(--accent),#1d4ed8);border:none;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:1rem;transition:all .3s}
  .prod-btn:hover{transform:scale(1.15);box-shadow:0 8px 20px rgba(37,99,235,.5)}

  /* CUSTOM TSHIRT */
  #custom{background:linear-gradient(135deg,var(--navy-mid),var(--navy))}
  .custom-grid{display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center}
  .custom-mockup{position:relative;display:flex;align-items:center;justify-content:center}
  .tshirt-display{width:320px;height:380px;background:linear-gradient(135deg,#1a3560,#0a1628);border-radius:24px;display:flex;align-items:center;justify-content:center;font-size:8rem;position:relative;border:1px solid var(--glass-border);box-shadow:var(--shadow)}
  .tshirt-display::before{content:'';position:absolute;inset:-1px;border-radius:24px;background:linear-gradient(135deg,rgba(37,99,235,.3),transparent,rgba(245,158,11,.2));z-index:-1}
  .floating-tag{position:absolute;background:var(--glass);backdrop-filter:blur(16px);border:1px solid var(--glass-border);border-radius:12px;padding:12px 16px;font-size:.8rem}
  .floating-tag.tl{top:-20px;left:-20px;animation:cardFloat 5s ease-in-out infinite}
  .floating-tag.br{bottom:-20px;right:-20px;animation:cardFloat 5s 2s ease-in-out infinite}
  .floating-tag .tag-val{font-weight:700;font-size:1.1rem;color:var(--accent-bright)}
  .steps{margin-top:40px;display:flex;flex-direction:column;gap:20px}
  .step{display:flex;gap:16px;align-items:flex-start}
  .step-num{width:40px;height:40px;min-width:40px;background:linear-gradient(135deg,var(--accent),#1d4ed8);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem;box-shadow:0 4px 16px rgba(37,99,235,.4)}
  .step-content h4{font-weight:600;margin-bottom:4px;font-size:.95rem}
  .step-content p{font-size:.82rem;color:var(--text-muted);line-height:1.5}

  /* SPORTSWEAR */
  #sportswear{background:var(--navy-mid)}
  .sport-hero{border-radius:var(--radius);overflow:hidden;background:linear-gradient(135deg,#0a1628,#1a3560);border:1px solid var(--glass-border);padding:60px;display:flex;align-items:center;gap:60px;margin-bottom:48px;position:relative}
  .sport-hero::before{content:'';position:absolute;right:0;top:0;width:50%;height:100%;background:url("data:image/svg+xml,%3Csvg width='400' height='400' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='200' cy='200' r='180' fill='none' stroke='rgba(37,99,235,0.15)' stroke-width='40'/%3E%3Ccircle cx='200' cy='200' r='120' fill='none' stroke='rgba(37,99,235,0.1)' stroke-width='30'/%3E%3C/svg%3E") no-repeat center right;background-size:contain}
  .sport-icon{font-size:5rem;animation:spin 10s linear infinite}
  @keyframes spin{from{transform:rotate(0)}to{transform:rotate(360deg)}}
  .sport-content h3{font-family:'Playfair Display',serif;font-size:2rem;font-weight:700;margin-bottom:12px}
  .sport-content p{color:var(--text-muted);line-height:1.6;max-width:480px}
  .sport-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
  .sport-card{background:var(--glass);border:1px solid var(--glass-border);border-radius:var(--radius);padding:32px 24px;text-align:center;transition:all .4s;cursor:pointer}
  .sport-card:hover{transform:translateY(-8px);border-color:var(--accent);box-shadow:0 24px 48px rgba(0,0,0,.3)}
  .sport-icon2{font-size:2.5rem;margin-bottom:16px}
  .sport-name{font-weight:700;margin-bottom:8px}
  .sport-desc{font-size:.82rem;color:var(--text-muted);line-height:1.5}

  /* GALLERY */
  #gallery{background:var(--navy)}
  .gallery-grid{display:grid;grid-template-columns:repeat(4,1fr);grid-template-rows:repeat(2,220px);gap:16px}
  .gallery-item{border-radius:var(--radius-sm);overflow:hidden;cursor:pointer;position:relative;transition:all .3s}
  .gallery-item:hover{transform:scale(1.02);z-index:2}
  .gallery-item.wide{grid-column:span 2}
  .gallery-item.tall{grid-row:span 2}
  .gallery-img{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:3rem;transition:transform .4s}
  .gallery-item:hover .gallery-img{transform:scale(1.08)}
  .gallery-item:nth-child(1) .gallery-img{background:linear-gradient(135deg,#0f2040,#1e4080)}
  .gallery-item:nth-child(2) .gallery-img{background:linear-gradient(135deg,#1a1040,#4c1d95)}
  .gallery-item:nth-child(3) .gallery-img{background:linear-gradient(135deg,#0f3050,#0e6ea6)}
  .gallery-item:nth-child(4) .gallery-img{background:linear-gradient(135deg,#1f2820,#166534)}
  .gallery-item:nth-child(5) .gallery-img{background:linear-gradient(135deg,#301010,#7f1d1d)}
  .gallery-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.7),transparent);opacity:0;transition:opacity .3s;display:flex;align-items:flex-end;padding:16px}
  .gallery-item:hover .gallery-overlay{opacity:1}
  .gallery-label{font-size:.85rem;font-weight:600}

  /* BULK ORDER */
  #bulk{background:var(--navy-mid)}
  .bulk-grid{display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:start}
  .bulk-features{display:flex;flex-direction:column;gap:24px;margin-bottom:40px}
  .bulk-feat{display:flex;gap:16px;align-items:flex-start}
  .feat-icon{width:48px;height:48px;min-width:48px;background:linear-gradient(135deg,rgba(37,99,235,.2),rgba(37,99,235,.05));border:1px solid rgba(37,99,235,.3);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem}
  .feat-content h4{font-weight:600;margin-bottom:4px}
  .feat-content p{font-size:.82rem;color:var(--text-muted);line-height:1.5}
  .form-card{background:var(--glass);backdrop-filter:blur(20px);border:1px solid var(--glass-border);border-radius:24px;padding:40px}
  .form-title{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;margin-bottom:28px}
  .form-group{margin-bottom:20px}
  .form-label{display:block;font-size:.8rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px}
  .form-input,.form-select,.form-textarea{width:100%;background:rgba(255,255,255,.05);border:1px solid var(--glass-border);border-radius:var(--radius-sm);padding:12px 16px;color:var(--white);font-size:.9rem;font-family:'DM Sans',sans-serif;transition:all .3s;outline:none}
  .form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--accent);background:rgba(37,99,235,.1)}
  .form-select{cursor:pointer}
  .form-select option{background:var(--navy-mid)}
  .form-textarea{resize:vertical;min-height:100px}
  .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
  .form-submit{width:100%;padding:14px;background:linear-gradient(135deg,var(--accent),#1d4ed8);border:none;border-radius:50px;color:#fff;font-size:.95rem;font-weight:600;cursor:pointer;transition:all .3s;margin-top:8px;letter-spacing:.5px}
  .form-submit:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(37,99,235,.5)}
  .whatsapp-btn{width:100%;padding:14px;background:linear-gradient(135deg,#25d366,#128c3e);border:none;border-radius:50px;color:#fff;font-size:.95rem;font-weight:600;cursor:pointer;transition:all .3s;display:flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;margin-top:12px}
  .whatsapp-btn:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(37,211,102,.4)}

  /* REVIEWS */
  #reviews{background:var(--navy)}
  .reviews-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:24px}
  .review-card{background:var(--glass);border:1px solid var(--glass-border);border-radius:var(--radius);padding:28px;transition:all .3s}
  .review-card:hover{transform:translateY(-4px);border-color:rgba(37,99,235,.3)}
  .review-stars{display:flex;gap:4px;margin-bottom:16px;font-size:1.1rem}
  .review-text{font-size:.9rem;color:rgba(255,255,255,.8);line-height:1.7;margin-bottom:20px;font-style:italic}
  .review-author{display:flex;align-items:center;gap:12px}
  .review-avatar{width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.1rem;font-weight:700;font-family:'Bebas Neue',sans-serif;letter-spacing:1px}
  .ra1{background:linear-gradient(135deg,var(--accent),#1d4ed8)}
  .ra2{background:linear-gradient(135deg,#7c3aed,#4c1d95)}
  .ra3{background:linear-gradient(135deg,#0891b2,#0e7490)}
  .ra4{background:linear-gradient(135deg,#d97706,#92400e)}
  .ra5{background:linear-gradient(135deg,#059669,#065f46)}
  .review-name{font-weight:600;font-size:.9rem}
  .review-school{font-size:.78rem;color:var(--text-muted)}
  .rating-summary{background:var(--glass);border:1px solid var(--glass-border);border-radius:var(--radius);padding:40px;text-align:center;margin-bottom:48px;display:flex;align-items:center;gap:48px;justify-content:center;flex-wrap:wrap}
  .rating-big{font-family:'Bebas Neue',sans-serif;font-size:5rem;letter-spacing:2px;line-height:1;background:linear-gradient(135deg,var(--white),var(--accent-bright));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
  .rating-stars-big{display:flex;gap:6px;font-size:1.8rem;margin:8px 0}
  .rating-count{font-size:.85rem;color:var(--text-muted)}
  .rating-bars{flex:1;max-width:300px;display:flex;flex-direction:column;gap:8px}
  .rbar-row{display:flex;align-items:center;gap:10px;font-size:.8rem}
  .rbar-label{min-width:40px;color:var(--text-muted)}
  .rbar-track{flex:1;height:6px;background:rgba(255,255,255,.1);border-radius:3px;overflow:hidden}
  .rbar-fill{height:100%;border-radius:3px;background:linear-gradient(90deg,var(--accent),var(--accent-bright))}
  .rbar-pct{min-width:36px;text-align:right;color:var(--text-muted);font-size:.75rem}

  /* ADMIN */
  #admin{background:var(--navy-mid)}
  .admin-panel{background:var(--glass);border:1px solid var(--glass-border);border-radius:24px;overflow:hidden}
  .admin-header{background:rgba(37,99,235,.15);border-bottom:1px solid var(--glass-border);padding:20px 32px;display:flex;align-items:center;gap:12px}
  .admin-dot{width:12px;height:12px;border-radius:50%}
  .admin-dot.red{background:#ef4444}
  .admin-dot.yellow{background:var(--gold)}
  .admin-dot.green{background:#22c55e}
  .admin-title{margin-left:8px;font-weight:600;font-size:.9rem;color:var(--text-muted)}
  .admin-body{display:grid;grid-template-columns:220px 1fr;min-height:480px}
  .admin-sidebar{border-right:1px solid var(--glass-border);padding:24px 0}
  .admin-nav-item{padding:12px 24px;display:flex;align-items:center;gap:12px;font-size:.85rem;cursor:pointer;transition:all .2s;color:var(--text-muted)}
  .admin-nav-item.active,.admin-nav-item:hover{background:rgba(37,99,235,.15);color:var(--white);border-left:3px solid var(--accent)}
  .admin-nav-item .nav-icon{font-size:1rem;min-width:20px}
  .admin-main{padding:32px}
  .admin-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:32px}
  .astat{background:rgba(255,255,255,.04);border:1px solid var(--glass-border);border-radius:12px;padding:20px}
  .astat-val{font-family:'Bebas Neue',sans-serif;font-size:1.8rem;letter-spacing:1px}
  .astat-label{font-size:.75rem;color:var(--text-muted);margin-top:4px}
  .astat-change{font-size:.72rem;margin-top:8px}
  .astat-change.up{color:#22c55e}
  .astat-change.down{color:#ef4444}
  .admin-table{width:100%;border-collapse:collapse;font-size:.82rem}
  .admin-table th{text-align:left;padding:10px 16px;color:var(--text-muted);font-weight:600;border-bottom:1px solid var(--glass-border);text-transform:uppercase;font-size:.72rem;letter-spacing:.5px}
  .admin-table td{padding:12px 16px;border-bottom:1px solid rgba(255,255,255,.04)}
  .admin-table tr:hover td{background:rgba(37,99,235,.07)}
  .order-status{display:inline-flex;padding:4px 10px;border-radius:50px;font-size:.72rem;font-weight:600}
  .status-pending{background:rgba(245,158,11,.15);color:var(--gold)}
  .status-processing{background:rgba(37,99,235,.15);color:var(--accent-bright)}
  .status-delivered{background:rgba(34,197,94,.15);color:#22c55e}
  .status-cancelled{background:rgba(239,68,68,.15);color:#ef4444}

  /* WHATSAPP FLOAT */
  .wa-float{position:fixed;bottom:28px;right:28px;z-index:999;display:flex;flex-direction:column;align-items:flex-end;gap:12px}
  .wa-popup{background:var(--white);color:var(--navy);border-radius:16px 16px 4px 16px;padding:12px 16px;font-size:.82rem;font-weight:500;box-shadow:0 8px 32px rgba(0,0,0,.3);animation:fadeUp .4s ease both;max-width:200px;line-height:1.4}
  .wa-btn{width:56px;height:56px;background:linear-gradient(135deg,#25d366,#128c3e);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.6rem;cursor:pointer;box-shadow:0 8px 24px rgba(37,211,102,.4);animation:waPulse 3s ease-in-out infinite;text-decoration:none}
  @keyframes waPulse{0%,100%{box-shadow:0 8px 24px rgba(37,211,102,.4)}50%{box-shadow:0 8px 36px rgba(37,211,102,.7)}}

  /* FOOTER */
  footer{background:var(--navy-mid);border-top:1px solid var(--glass-border);padding:80px 5% 32px}
  .footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:60px;margin-bottom:60px}
  .footer-brand .logo{font-size:2rem;display:block;margin-bottom:16px}
  .footer-brand p{font-size:.85rem;color:var(--text-muted);line-height:1.7;max-width:280px}
  .footer-socials{display:flex;gap:12px;margin-top:24px}
  .social-btn{width:40px;height:40px;background:var(--glass);border:1px solid var(--glass-border);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1rem;cursor:pointer;transition:all .3s}
  .social-btn:hover{background:var(--accent);border-color:var(--accent);transform:translateY(-3px)}
  .footer-col h5{font-weight:700;margin-bottom:20px;font-size:.9rem;letter-spacing:.5px}
  .footer-links{display:flex;flex-direction:column;gap:10px}
  .footer-links a{color:var(--text-muted);text-decoration:none;font-size:.85rem;transition:color .2s}
  .footer-links a:hover{color:var(--white)}
  .footer-bottom{border-top:1px solid var(--glass-border);padding-top:28px;display:flex;justify-content:space-between;align-items:center;flex-wrap:gap}
  .footer-copy{font-size:.8rem;color:var(--text-muted)}
  .footer-tags{display:flex;gap:12px;flex-wrap:wrap}
  .footer-tag{background:var(--glass);border:1px solid var(--glass-border);padding:4px 12px;border-radius:50px;font-size:.72rem;color:var(--text-muted)}

  /* MOBILE */
  @media(max-width:1024px){
    .hero-visual{display:none}
    .custom-grid,.bulk-grid{grid-template-columns:1fr}
    .footer-grid{grid-template-columns:1fr 1fr;gap:40px}
    .admin-body{grid-template-columns:1fr}
    .admin-sidebar{display:none}
  }
  @media(max-width:768px){
    .nav-links{display:none}
    .hamburger{display:flex}
    h1{font-size:2.4rem}
    .hero-stats{gap:24px}
    .sport-hero{flex-direction:column;gap:24px;padding:32px}
    .sport-grid{grid-template-columns:1fr}
    .gallery-grid{grid-template-columns:repeat(2,1fr);grid-auto-rows:160px}
    .gallery-item.wide{grid-column:span 1}
    .footer-grid{grid-template-columns:1fr}
    .admin-stats{grid-template-columns:repeat(2,1fr)}
    .form-row{grid-template-columns:1fr}
    .rating-summary{gap:24px}
    .cat-grid{grid-template-columns:repeat(2,1fr)}
  }
  @media(max-width:480px){
    section{padding:70px 4%}
    .hero-stats{flex-wrap:wrap;gap:20px}
    .cat-grid{grid-template-columns:1fr}
    .gallery-grid{grid-template-columns:1fr}
    .gallery-item.wide,.gallery-item.tall{grid-column:span 1;grid-row:span 1}
    .admin-stats{grid-template-columns:1fr}
  }

  /* ANIMATIONS */
  .reveal{opacity:0;transform:translateY(40px);transition:all .7s ease}
  .reveal.visible{opacity:1;transform:translateY(0)}
  .reveal-left{opacity:0;transform:translateX(-40px);transition:all .7s ease}
  .reveal-left.visible{opacity:1;transform:translateX(0)}
  .reveal-right{opacity:0;transform:translateX(40px);transition:all .7s ease}
  .reveal-right.visible{opacity:1;transform:translateX(0)}

  /* MOBILE MENU */
  .mobile-menu{position:fixed;inset:0;background:rgba(10,22,40,.97);z-index:1001;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:32px;opacity:0;pointer-events:none;transition:opacity .3s}
  .mobile-menu.open{opacity:1;pointer-events:all}
  .mobile-menu a{color:#fff;text-decoration:none;font-size:1.6rem;font-family:'Playfair Display',serif;font-weight:700;transition:color .2s}
  .mobile-menu a:hover{color:var(--accent-bright)}
  .mobile-close{position:absolute;top:24px;right:24px;font-size:2rem;cursor:pointer;color:var(--text-muted)}

  /* NOTIFICATION TOAST */
  .toast{position:fixed;top:90px;right:24px;background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff;padding:14px 20px;border-radius:12px;font-size:.85rem;font-weight:600;z-index:9999;transform:translateX(120%);transition:transform .4s;box-shadow:0 8px 24px rgba(34,197,94,.4);display:flex;align-items:center;gap:8px}
  .toast.show{transform:translateX(0)}
</style>
</head>
<body>

<!-- TOAST -->
<div class="toast" id="toast">✓ <span id="toastMsg">Added to cart!</span></div>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
  <span class="mobile-close" onclick="closeMobile()">✕</span>
  <a href="#hero" onclick="closeMobile()">Home</a>
  <a href="#categories" onclick="closeMobile()">Collections</a>
  <a href="#custom" onclick="closeMobile()">Custom Print</a>
  <a href="#sportswear" onclick="closeMobile()">Sportswear</a>
  <a href="#bulk" onclick="closeMobile()">Bulk Orders</a>
  <a href="#contact" onclick="closeMobile()">Contact</a>
</div>

<!-- NAV -->
<nav>
  <div class="logo">Uniform<span>Pro</span></div>
  <ul class="nav-links">
    <li><a href="#hero">Home</a></li>
    <!-- <li><a href="#categories">Collections</a></li> -->
    <li><a href="#products">Products</a></li>
    <li><a href="#custom">Custom Print</a></li>
    <!-- <li><a href="#sportswear">Sportswear</a></li> -->
    <li><a href="#bulk">Bulk Orders</a></li>
    <li><a href="#admin">Dashboard</a></li>
  </ul>
  <button class="nav-cta" onclick="showToast('Opening WhatsApp...')">📲 Order Now</button>
  <div class="hamburger" onclick="openMobile()"><span></span><span></span><span></span></div>
</nav>

<!-- HERO -->
<section id="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="hero-orbs">
    <div class="orb orb1"></div>
    <div class="orb orb2"></div>
    <div class="orb orb3"></div>
  </div>
  <div class="hero-content">
    <div class="hero-badge">🎽 Premium Uniform Specialist · Since 2010</div>
    <h1>School Uniforms<span class="line2">Redefined.</span></h1>
    <p class="hero-sub">Premium quality school uniforms, custom printed T-shirts and sportswear for schools, colleges and institutions across Tamil Nadu. Bulk orders with fast delivery.</p>
    <div class="hero-btns">
      <button class="btn-primary" onclick="document.getElementById('products').scrollIntoView({behavior:'smooth'})">🛍️ Shop Collection</button>
      <button class="btn-ghost" onclick="document.getElementById('bulk').scrollIntoView({behavior:'smooth'})">📋 Bulk Enquiry</button>
    </div>
    <div class="hero-stats">
      <div class="stat-item"><div class="stat-num">500+</div><div class="stat-label">Schools Served</div></div>
      <div class="stat-item"><div class="stat-num">50K+</div><div class="stat-label">Uniforms Made</div></div>
      <div class="stat-item"><div class="stat-num">15+</div><div class="stat-label">Years Experience</div></div>
      <div class="stat-item"><div class="stat-num">4.9★</div><div class="stat-label">Customer Rating</div></div>
    </div>
  </div>
  <div class="hero-visual">
    <div class="hero-card-stack">
      <div class="hero-card main">
        <div class="card-img-placeholder" style="background:linear-gradient(135deg,#1a3560,#2563eb)">🎽</div>
        <div class="card-info">
          <div class="card-title">Classic School Uniform</div>
          <div class="card-price">From ₹450 / set</div>
        </div>
      </div>
      <div class="hero-card secondary">
        <div class="card-img-placeholder" style="background:linear-gradient(135deg,#1e3a5f,#0ea5e9)">👕</div>
        <div class="card-info">
          <div class="card-title">Custom T-Shirt</div>
          <div class="card-price">From ₹180</div>
        </div>
      </div>
      <div class="hero-card accent-card" style="display:flex;align-items:center;padding:20px;gap:12px">
        <div style="font-size:2rem">🏆</div>
        <div>
          <div style="font-size:.75rem;font-weight:700">Best Quality</div>
          <div style="font-size:.7rem;color:var(--text-muted)">Premium Fabric</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<!-- <section id="categories">
  <div class="section-header reveal">
    <div class="section-label">Our Collections</div>
    <h2 class="section-title">Everything Your School Needs</h2>
    <p class="section-sub">From daily wear uniforms to sports kits and custom printed apparel — we've got you covered with quality and style.</p>
  </div>
  <div class="cat-grid">
    <div class="cat-card reveal" onclick="showToast('Opening School Uniforms...')">
      <div class="cat-arrow">→</div>
      <div class="cat-icon-bg">🎒</div>
      <div class="cat-body">
        <div class="cat-name">School Uniforms</div>
        <div class="cat-desc">Formal shirts, trousers, skirts and complete sets for all grades and institutions.</div>
      </div>
    </div>
    <div class="cat-card reveal" onclick="showToast('Opening Custom T-Shirts...')">
      <div class="cat-arrow">→</div>
      <div class="cat-icon-bg">🖨️</div>
      <div class="cat-body">
        <div class="cat-name">Custom T-Shirts</div>
        <div class="cat-desc">Screen print, digital print, embroidery on round neck, polo and collar tees.</div>
      </div>
    </div>
    <div class="cat-card reveal" onclick="showToast('Opening Sportswear...')">
      <div class="cat-arrow">→</div>
      <div class="cat-icon-bg">⚽</div>
      <div class="cat-body">
        <div class="cat-name">Sportswear & Kits</div>
        <div class="cat-desc">Cricket, football, basketball kits and PT wear for school sports events.</div>
      </div>
    </div>
    <div class="cat-card reveal" onclick="showToast('Opening Lab Coats...')">
      <div class="cat-arrow">→</div>
      <div class="cat-icon-bg">🧪</div>
      <div class="cat-body">
        <div class="cat-name">Lab Coats & Aprons</div>
        <div class="cat-desc">Science lab coats, art aprons and craft wear for school departments.</div>
      </div>
    </div>
  </div>
</section> -->

<!-- PRODUCTS -->
<section id="products">
  <div class="section-header reveal">
    <div class="section-label">Product Catalogue</div>
    <h2 class="section-title">Browse Our Range</h2>
    <p class="section-sub">Quality products at competitive prices with bulk discounts available for all institutions.</p>
  </div>
  <div class="prod-tabs">
    <button class="prod-tab active" onclick="setTab(this)">All Products</button>
    <button class="prod-tab" onclick="setTab(this)">Uniforms</button>
    <button class="prod-tab" onclick="setTab(this)">T-Shirts</button>
    <button class="prod-tab" onclick="setTab(this)">Sportswear</button>
    <button class="prod-tab" onclick="setTab(this)">Accessories</button>
  </div>
  <div class="prod-grid">
    <div class="prod-card reveal">
      <div class="prod-img">🎽<div class="prod-badge">Best Seller</div><div class="prod-wishlist" onclick="event.stopPropagation();toggleWish(this)">🤍</div></div>
      <div class="prod-body">
        <div class="prod-cat">School Uniform</div>
        <div class="prod-name">Classic White & Navy Full Set</div>
        <div class="prod-footer">
          <div class="prod-price">₹450 <span>/ set</span></div>
          <button class="prod-btn" onclick="showToast('Added to enquiry!')">+</button>
        </div>
      </div>
    </div>
    <div class="prod-card reveal">
      <div class="prod-img">👕<div class="prod-badge new">New</div><div class="prod-wishlist" onclick="event.stopPropagation();toggleWish(this)">🤍</div></div>
      <div class="prod-body">
        <div class="prod-cat">Custom T-Shirt</div>
        <div class="prod-name">Polo Neck Custom Print Tee</div>
        <div class="prod-footer">
          <div class="prod-price">₹220 <span>/ pc</span></div>
          <button class="prod-btn" onclick="showToast('Added to enquiry!')">+</button>
        </div>
      </div>
    </div>
    <div class="prod-card reveal">
      <div class="prod-img">⚽<div class="prod-wishlist" onclick="event.stopPropagation();toggleWish(this)">🤍</div></div>
      <div class="prod-body">
        <div class="prod-cat">Sports Kit</div>
        <div class="prod-name">Football Jersey & Short Set</div>
        <div class="prod-footer">
          <div class="prod-price">₹380 <span>/ set</span></div>
          <button class="prod-btn" onclick="showToast('Added to enquiry!')">+</button>
        </div>
      </div>
    </div>
    <!-- <div class="prod-card reveal">
      <div class="prod-img">🎒<div class="prod-badge">Bulk Deal</div><div class="prod-wishlist" onclick="event.stopPropagation();toggleWish(this)">🤍</div></div>
      <div class="prod-body">
        <div class="prod-cat">Uniform Set</div>
        <div class="prod-name">Girls Salwar Kameez Uniform</div>
        <div class="prod-footer">
          <div class="prod-price">₹490 <span>/ set</span></div>
          <button class="prod-btn" onclick="showToast('Added to enquiry!')">+</button>
        </div>
      </div> -->
    <!-- </div> -->
    <!-- <div class="prod-card reveal">
      <div class="prod-img">🧢<div class="prod-wishlist" onclick="event.stopPropagation();toggleWish(this)">🤍</div></div>
      <div class="prod-body">
        <div class="prod-cat">Accessories</div>
        <div class="prod-name">Custom Embroidered School Cap</div>
        <div class="prod-footer">
          <div class="prod-price">₹120 <span>/ pc</span></div>
          <button class="prod-btn" onclick="showToast('Added to enquiry!')">+</button>
        </div>
      </div> -->
    <!-- </div> -->
    <div class="prod-card reveal">
      <div class="prod-img">🏃<div class="prod-badge new">New</div><div class="prod-wishlist" onclick="event.stopPropagation();toggleWish(this)">🤍</div></div>
      <div class="prod-body">
        <div class="prod-cat">PT Wear</div>
        <div class="prod-name">Dry-Fit PT Track Suit</div>
        <div class="prod-footer">
          <div class="prod-price">₹650 <span>/ set</span></div>
          <button class="prod-btn" onclick="showToast('Added to enquiry!')">+</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CUSTOM TSHIRT -->
<section id="custom">
  <div class="custom-grid">
    <div class="reveal-left">
      <div class="section-label">Custom Printing</div>
      <h2 class="section-title">Your Design, Our Quality</h2>
      <p class="section-sub" style="margin-bottom:32px">Upload your school logo or design. We print using screen printing, DTG digital printing, and embroidery — vibrant and long-lasting.</p>
      <div class="steps">
        <div class="step">
          <div class="step-num">1</div>
          <div class="step-content"><h4>Choose Your Garment</h4><p>Round neck, polo, collar, full sleeve — pick your preferred style and fabric.</p></div>
        </div>
        <div class="step">
          <div class="step-num">2</div>
          <div class="step-content"><h4>Upload Your Design</h4><p>Send your school logo, text, or artwork via WhatsApp or email.</p></div>
        </div>
        <div class="step">
          <div class="step-num">3</div>
          <div class="step-content"><h4>Get a Free Sample</h4><p>We send a digital mockup + physical sample before bulk production.</p></div>
        </div>
        <div class="step">
          <div class="step-num">4</div>
          <div class="step-content"><h4>Bulk Delivery</h4><p>Packed and delivered to your school within 7–10 working days.</p></div>
        </div>
      </div>
      <button class="btn-primary" style="margin-top:36px" onclick="showToast('Opening WhatsApp for custom order...')">📲 Start Custom Order</button>
    </div>
    <div class="custom-mockup reveal-right">
      <div class="tshirt-display">
        🎽
        <div class="floating-tag tl"><div style="font-size:.7rem;color:var(--text-muted)">Print Method</div><div class="tag-val">Screen Print</div></div>
        <div class="floating-tag br"><div style="font-size:.7rem;color:var(--text-muted)">Min. Order</div><div class="tag-val">50 pcs</div></div>
      </div>
    </div>
  </div>
</section>

<!-- SPORTSWEAR -->
<!-- <section id="sportswear">
  <div class="section-header reveal">
    <div class="section-label">Sportswear</div>
    <h2 class="section-title">Performance Meets Style</h2>
  </div>
  <div class="sport-hero reveal">
    <div class="sport-icon">⚽</div>
    <div class="sport-content">
      <h3>Full Sports Kit Customization</h3>
      <p>From cricket whites to football jerseys, basketball uniforms to athletics gear — we manufacture complete sports kits with team names, numbers and school logos. Sublimation printing for vibrant, fade-resistant colors.</p>
      <button class="btn-primary" style="margin-top:24px" onclick="showToast('Opening sports enquiry...')">Get Sports Quote →</button>
    </div>
  </div>
  <div class="sport-grid">
    <div class="sport-card reveal">
      <div class="sport-icon2">🏏</div>
      <div class="sport-name">Cricket Kits</div>
      <div class="sport-desc">Full whites, practice jerseys, caps and protective gear for school cricket teams.</div>
    </div>
    <div class="sport-card reveal">
      <div class="sport-icon2">⚽</div>
      <div class="sport-name">Football Jerseys</div>
      <div class="sport-desc">Home & away kits with sublimation printing, numbered jerseys and shorts.</div>
    </div>
    <div class="sport-card reveal">
      <div class="sport-icon2">🏀</div>
      <div class="sport-name">Basketball Uniforms</div>
      <div class="sport-desc">Mesh dry-fit jerseys and shorts for school basketball tournaments.</div>
    </div>
    <div class="sport-card reveal">
      <div class="sport-icon2">🏃</div>
      <div class="sport-name">Athletics & PT Wear</div>
      <div class="sport-desc">Track suits, shorts and t-shirts for PT classes and athletic events.</div>
    </div>
    <div class="sport-card reveal">
      <div class="sport-icon2">🏊</div>
      <div class="sport-name">Swimming Wear</div>
      <div class="sport-desc">School-logo swimwear and swim caps for aquatic events and classes.</div>
    </div>
    <div class="sport-card reveal">
      <div class="sport-icon2">🤸</div>
      <div class="sport-name">Gymnastics & Yoga</div>
      <div class="sport-desc">Flexible, comfortable yoga wear and gymnastics leotards for school programs.</div>
    </div>
  </div>
</section> -->

<!-- GALLERY -->
<section id="gallery">
  <div class="section-header center reveal">
    <div class="section-label">Gallery</div>
    <h2 class="section-title">Our Work Speaks</h2>
    <p class="section-sub">A glimpse of the quality and variety we deliver to schools and institutions.</p>
  </div>
  <div class="gallery-grid">
    <div class="gallery-item wide tall reveal">
      <div class="gallery-img">🎽</div>
      <div class="gallery-overlay"><span class="gallery-label">School Uniform Collection</span></div>
    </div>
    <div class="gallery-item reveal">
      <div class="gallery-img">👕</div>
      <div class="gallery-overlay"><span class="gallery-label">Custom T-Shirts</span></div>
    </div>
    <div class="gallery-item reveal">
      <div class="gallery-img">⚽</div>
      <div class="gallery-overlay"><span class="gallery-label">Sports Kits</span></div>
    </div>
    <div class="gallery-item reveal">
      <div class="gallery-img">🧥</div>
      <div class="gallery-overlay"><span class="gallery-label">Lab Coats</span></div>
    </div>
    <div class="gallery-item reveal">
      <div class="gallery-img">🏃</div>
      <div class="gallery-overlay"><span class="gallery-label">Track Suits</span></div>
    </div>
  </div>
</section>

<!-- BULK ORDER -->
<section id="bulk">
  <div class="bulk-grid">
    <div class="reveal-left">
      <div class="section-label">Bulk Orders</div>
      <h2 class="section-title">Special Rates for Schools & Institutions</h2>
      <p class="section-sub" style="margin-bottom:36px">We specialize in bulk uniform orders with competitive pricing, fast turnaround and quality guarantees.</p>
      <div class="bulk-features">
        <div class="bulk-feat">
          <div class="feat-icon">🏷️</div>
          <div class="feat-content"><h4>Wholesale Pricing</h4><p>Up to 40% discount on orders above 100 pieces. Special rates for annual contracts.</p></div>
        </div>
        <div class="bulk-feat">
          <div class="feat-icon">🚚</div>
          <div class="feat-content"><h4>Free Delivery</h4><p>Free shipping within Tiruppur and neighboring districts on bulk orders above ₹10,000.</p></div>
        </div>
        <div class="bulk-feat">
          <div class="feat-icon">✅</div>
          <div class="feat-content"><h4>Quality Guarantee</h4><p>100% quality inspection before dispatch. Free replacement for defective pieces.</p></div>
        </div>
        <div class="bulk-feat">
          <div class="feat-icon">📋</div>
          <div class="feat-content"><h4>GST Invoice</h4><p>Proper GST billing for all institutional orders. Supported school budget documentation.</p></div>
        </div>
      </div>
    </div>
    <div class="reveal-right">
      <div class="form-card">
        <div class="form-title">📋 Bulk Order Enquiry</div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Your Name</label>
            <input type="text" name="name" class="form-input" placeholder="Principal / Manager">
          </div>
          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input type="tel"  name="phno" class="form-input" placeholder="+91 98765 43210">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">School / Institution Name</label>
          <input type="text"  name="schoolname" class="form-input" placeholder="e.g. St. Xavier's School, Tiruppur">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Product Type</label>
            <select class="form-select" name="pt">
              <option>School Uniforms</option>
              <option>Custom T-Shirts</option>
              <option>Sports Kits</option>
              <option>PT Wear</option>
              <option>Multiple Items</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Quantity Required</label>
            <select class="form-select" name="qr">
              <option>50 – 100 pieces</option>
              <option>100 – 250 pieces</option>
              <option>250 – 500 pieces</option>
              <option>500+ pieces</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Additional Requirements</label>
          <textarea class="form-textarea" name="Require" placeholder="Logo printing, sizes, delivery date, customization details..."></textarea>
        </div>
        <button class="form-submit" onclick="submitForm()">🚀 Submit Enquiry</button>
        <a class="whatsapp-btn" href="#" onclick="showToast('Opening WhatsApp...');return false;">
          <span>📲</span> Quick Order via WhatsApp
        </a>
      </div>
    </div>
  </div>
</section>

<!-- REVIEWS -->
<section id="reviews">
  <div class="section-header center reveal">
    <div class="section-label">Customer Reviews</div>
    <h2 class="section-title">What Schools Say About Us</h2>
    <p class="section-sub">Trusted by 500+ schools and institutions across Tamil Nadu.</p>
  </div>
  <div class="rating-summary reveal">
    <div>
      <div class="rating-big">4.9</div>
      <div class="rating-stars-big">⭐⭐⭐⭐⭐</div>
      <div class="rating-count">Based on 1,240 reviews</div>
    </div>
    <div class="rating-bars">
      <div class="rbar-row"><span class="rbar-label">5 ★</span><div class="rbar-track"><div class="rbar-fill" style="width:88%"></div></div><span class="rbar-pct">88%</span></div>
      <div class="rbar-row"><span class="rbar-label">4 ★</span><div class="rbar-track"><div class="rbar-fill" style="width:9%"></div></div><span class="rbar-pct">9%</span></div>
      <div class="rbar-row"><span class="rbar-label">3 ★</span><div class="rbar-track"><div class="rbar-fill" style="width:2%"></div></div><span class="rbar-pct">2%</span></div>
      <div class="rbar-row"><span class="rbar-label">2 ★</span><div class="rbar-track"><div class="rbar-fill" style="width:1%"></div></div><span class="rbar-pct">1%</span></div>
      <div class="rbar-row"><span class="rbar-label">1 ★</span><div class="rbar-track"><div class="rbar-fill" style="width:0%"></div></div><span class="rbar-pct">0%</span></div>
    </div>
  </div>
  <div class="reviews-grid">
    <div class="review-card reveal">
      <div class="review-stars">⭐⭐⭐⭐⭐</div>
      <p class="review-text">"Excellent quality uniforms. Placed a bulk order of 600 sets for our school and received on time with perfect stitching and finish. Highly recommended for all schools."</p>
      <div class="review-author">
        <div class="review-avatar ra1">M</div>
        <div><div class="review-name">Mrs. Meenakshi S.</div><div class="review-school">Principal, Sri Vidya Mandir CBSE School</div></div>
      </div>
    </div>
    <div class="review-card reveal">
      <div class="review-stars">⭐⭐⭐⭐⭐</div>
      <p class="review-text">"Custom printed T-shirts for our annual day came out beautifully. The logo print was crisp and the fabric was very comfortable. Great value for money!"</p>
      <div class="review-author">
        <div class="review-avatar ra2">R</div>
        <div><div class="review-name">Mr. Rajesh K.</div><div class="review-school">Teacher, Government High School, Tiruppur</div></div>
      </div>
    </div>
    <div class="review-card reveal">
      <div class="review-stars">⭐⭐⭐⭐⭐</div>
      <p class="review-text">"Football kits for our district-level tournament were professional quality. The sublimation printing is vibrant and players loved wearing them. Thank you UniformPro!"</p>
      <div class="review-author">
        <div class="review-avatar ra3">A</div>
        <div><div class="review-name">Arjun T.</div><div class="review-school">Sports Coach, Kongu Vellalar Institute</div></div>
      </div>
    </div>
    <div class="review-card reveal">
      <div class="review-stars">⭐⭐⭐⭐⭐</div>
      <p class="review-text">"WhatsApp ordering was so convenient! Sent the logo, got a sample in 2 days, approved and received 250 polo tees in a week. Fast and reliable service."</p>
      <div class="review-author">
        <div class="review-avatar ra4">P</div>
        <div><div class="review-name">Priya M.</div><div class="review-school">Admin Manager, Bharathi Matriculation School</div></div>
      </div>
    </div>
    <div class="review-card reveal">
      <div class="review-stars">⭐⭐⭐⭐⭐</div>
      <p class="review-text">"Quality of fabric is outstanding. The color stays even after multiple washes. We've been ordering from them for 5 years now for all our 3 school branches."</p>
      <div class="review-author">
        <div class="review-avatar ra5">S</div>
        <div><div class="review-name">Mr. Suresh R.</div><div class="review-school">Trustee, Rainbow Public School Group</div></div>
      </div>
    </div>
    <div class="review-card reveal">
      <div class="review-stars">⭐⭐⭐⭐⭐</div>
      <p class="review-text">"Delivered 800 uniform sets on schedule before school reopening. Pricing was the best in Tiruppur. GST invoice was provided immediately. Will definitely reorder."</p>
      <div class="review-author">
        <div class="review-avatar ra1">K</div>
        <div><div class="review-name">Kavitha N.</div><div class="review-school">Purchase Officer, Annai Velankanni Schools</div></div>
      </div>
    </div>
  </div>
</section>

<!-- ADMIN DASHBOARD -->
<section id="admin">
  <div class="section-header reveal">
    <div class="section-label">Admin Panel</div>
    <h2 class="section-title">Order Dashboard</h2>
    <p class="section-sub">Manage orders, track inventory and monitor sales performance in real-time.</p>
  </div>
  <div class="admin-panel reveal">
    <div class="admin-header">
      <div class="admin-dot red"></div>
      <div class="admin-dot yellow"></div>
      <div class="admin-dot green"></div>
      <span class="admin-title">UniformPro Admin — Orders & Analytics</span>
    </div>
    <div class="admin-body">
      <div class="admin-sidebar">
        <div class="admin-nav-item active"><span class="nav-icon">📊</span> Dashboard</div>
        <div class="admin-nav-item" onclick="switchTab(this)"><span class="nav-icon">🛒</span> Orders</div>
        <div class="admin-nav-item" onclick="switchTab(this)"><span class="nav-icon">🎽</span> Products</div>
        <div class="admin-nav-item" onclick="switchTab(this)"><span class="nav-icon">👥</span> Customers</div>
        <div class="admin-nav-item" onclick="switchTab(this)"><span class="nav-icon">📦</span> Inventory</div>
        <div class="admin-nav-item" onclick="switchTab(this)"><span class="nav-icon">💳</span> Payments</div>
        <div class="admin-nav-item" onclick="switchTab(this)"><span class="nav-icon">⚙️</span> Settings</div>
      </div>
      <div class="admin-main">
        <div class="admin-stats">
          <div class="astat">
            <div class="astat-val" style="color:#3b82f6">₹2.4L</div>
            <div class="astat-label">This Month Revenue</div>
            <div class="astat-change up">↑ 18% vs last month</div>
          </div>
          <div class="astat">
            <div class="astat-val" style="color:#22c55e">148</div>
            <div class="astat-label">Active Orders</div>
            <div class="astat-change up">↑ 12 new today</div>
          </div>
          <div class="astat">
            <div class="astat-val" style="color:#f59e0b">3,280</div>
            <div class="astat-label">Items in Stock</div>
            <div class="astat-change down">↓ 120 shipped</div>
          </div>
          <div class="astat">
            <div class="astat-val" style="color:#a855f7">62</div>
            <div class="astat-label">Schools Served</div>
            <div class="astat-change up">↑ 4 new this month</div>
          </div>
        </div>
        <table class="admin-table">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>School / Customer</th>
              <th>Product</th>
              <th>Qty</th>
              <th>Amount</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>#UP-2024</td>
              <td>St. Xavier's School</td>
              <td>School Uniforms (Full Set)</td>
              <td>200</td>
              <td>₹90,000</td>
              <td><span class="order-status status-delivered">✓ Delivered</span></td>
            </tr>
            <tr>
              <td>#UP-2023</td>
              <td>Bharathi Matric School</td>
              <td>Custom Polo T-Shirts</td>
              <td>150</td>
              <td>₹33,000</td>
              <td><span class="order-status status-processing">⟳ Processing</span></td>
            </tr>
            <tr>
              <td>#UP-2022</td>
              <td>Kongu Engineering College</td>
              <td>Football Kits (Full)</td>
              <td>80</td>
              <td>₹30,400</td>
              <td><span class="order-status status-processing">⟳ Processing</span></td>
            </tr>
            <tr>
              <td>#UP-2021</td>
              <td>Government Girls School</td>
              <td>Salwar Kameez Uniform Set</td>
              <td>300</td>
              <td>₹1,47,000</td>
              <td><span class="order-status status-pending">⧗ Pending</span></td>
            </tr>
            <tr>
              <td>#UP-2020</td>
              <td>Rainbow Public School</td>
              <td>PT Track Suit</td>
              <td>120</td>
              <td>₹78,000</td>
              <td><span class="order-status status-delivered">✓ Delivered</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer id="contact">
  <div class="footer-grid">
    <div class="footer-brand">
      <span class="logo">Uniform<span>Pro</span></span>
      <p>Tiruppur's trusted school uniform manufacturer and custom apparel printer. Quality, reliability and competitive pricing since 2010.</p>
      <div class="footer-socials">
        <div class="social-btn" onclick="showToast('Opening Facebook...')">📘</div>
        <div class="social-btn" onclick="showToast('Opening Instagram...')">📸</div>
        <div class="social-btn" onclick="showToast('Opening YouTube...')">▶️</div>
        <div class="social-btn" onclick="showToast('Opening WhatsApp...')">📲</div>
      </div>
    </div>
    <div class="footer-col">
      <h5>Products</h5>
      <div class="footer-links">
        <a href="#">School Uniforms</a>
        <a href="#">Custom T-Shirts</a>
        <a href="#">Sports Kits</a>
        <a href="#">PT Wear</a>
        <a href="#">Lab Coats</a>
        <a href="#">Accessories</a>
      </div>
    </div>
    <div class="footer-col">
      <h5>Services</h5>
      <div class="footer-links">
        <a href="#">Bulk Orders</a>
        <a href="#">Screen Printing</a>
        <a href="#">Embroidery</a>
        <a href="#">Sublimation Print</a>
        <a href="#">Logo Design</a>
        <a href="#">Express Delivery</a>
      </div>
    </div>
    <div class="footer-col">
      <h5>Contact Us</h5>
      <div class="footer-links">
        <a href="#">📍 Tiruppur, Tamil Nadu</a>
        <a href="#">📞 +91 98765 43210</a>
        <a href="#">📧 info@uniformpro.in</a>
        <a href="#">⏰ Mon–Sat: 9AM–7PM</a>
        <a href="#">🏭 Factory Visit Welcome</a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="footer-copy">© 2024 UniformPro. All rights reserved. Made in Tiruppur 🇮🇳</div>
    <div class="footer-tags">
      <span class="footer-tag">School Uniforms</span>
      <span class="footer-tag">Custom T-Shirts</span>
      <span class="footer-tag">Tiruppur</span>
      <span class="footer-tag">Tamil Nadu</span>
    </div>
  </div>
</footer>

<!-- WHATSAPP FLOAT -->
<div class="wa-float">
  <div class="wa-popup" id="waPopup">👋 Hi! Order via WhatsApp — quick & easy!</div>
  <a class="wa-btn" href="#" onclick="showToast('Opening WhatsApp...');return false;" title="Order on WhatsApp">💬</a>
</div>

<script>
  // SCROLL REVEAL
  const reveals = document.querySelectorAll('.reveal,.reveal-left,.reveal-right');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((e,i) => {
      if(e.isIntersecting){
        setTimeout(() => e.target.classList.add('visible'), i * 80);
      }
    });
  },{threshold:0.1});
  reveals.forEach(el => observer.observe(el));

  // TOAST
  function showToast(msg){
    const t = document.getElementById('toast');
    document.getElementById('toastMsg').textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2800);
  }

  // WISHLIST
  function toggleWish(el){
    el.textContent = el.textContent === '🤍' ? '❤️' : '🤍';
    if(el.textContent === '❤️') showToast('Added to wishlist!');
  }

  // PRODUCT TABS
  function setTab(el){
    document.querySelectorAll('.prod-tab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    showToast('Showing: ' + el.textContent);
  }

  // FORM SUBMIT
  function submitForm(){
    showToast('✅ Enquiry submitted! We\'ll call you within 2 hours.');
  }

  // ADMIN NAV
  function switchTab(el){
    document.querySelectorAll('.admin-nav-item').forEach(i => i.classList.remove('active'));
    el.classList.add('active');
    showToast('Switched to: ' + el.textContent.trim());
  }

  // MOBILE MENU
  function openMobile(){ document.getElementById('mobileMenu').classList.add('open'); }
  function closeMobile(){ document.getElementById('mobileMenu').classList.remove('open'); }

  // HIDE WHATSAPP POPUP AFTER 5s
  setTimeout(() => { const p = document.getElementById('waPopup'); if(p) p.style.opacity = '0'; }, 5000);

  // NAV SCROLL EFFECT
  window.addEventListener('scroll', () => {
    document.querySelector('nav').style.background =
      window.scrollY > 60 ? 'rgba(10,22,40,0.97)' : 'rgba(10,22,40,0.85)';
  });
</script>
</body>
</html>
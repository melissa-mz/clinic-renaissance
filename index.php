<?php
// OUMNIA CLINIC — index.php
$tel_fixe   = "+213 560 02 32 56";
$tel_mobile = "+213 560 02 32 56";
$whatsapp   = "213560023256"; // format international pour lien wa.me
$whatsapp_display = "+213 560 02 32 56";
$email      = "contact@oumniaclinic.com";
$insta_url  = "https://www.instagram.com/oumnia_clinic/";
$fb_url     = "https://www.facebook.com/oumnia_clinic/";
$adresse    = "Sidi Yahia, Alger";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Oumnia Clinic — Sidi Yahia</title>
<meta name="description" content="Oumnia Clinic — médecine esthétique, épilation laser et dermatologie à Sidi Yahia.">
<link rel="icon" type="image/jpeg" href="images/logo.jpg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>

@import url('https://fonts.googleapis.com/css2?family=Didot&display=swap');

:root{
  --cream:      #FBF7F2;
  --beige:      #EFE2D2;
  --garnet:     #6E1423;
  --garnet-2:   #8C1F2E;
  --gold:       #C7A567;
  --text-dark:  #1C1315;
  --text-soft:  #6B5A5C;
  --white:      #FFFFFF;

  --font-body:    'Jost', sans-serif;
  --font-titre:   'Didot', 'Bodoni', 'Bodoni MT', 'Didot LT STD', 'Hoefler Text', 'Garamond', 'Times New Roman', serif;

  --radius-lg: 36px;
  --radius-md: 18px;
  --shadow-soft: 0 20px 50px rgba(110, 20, 35, 0.12);
}

*{ margin:0; padding:0; box-sizing:border-box; }
html{ scroll-behavior:smooth; overflow-x:hidden; scroll-padding-top: 90px; }
@media (max-width:720px){ html{ scroll-padding-top: 180px; } }
body{
  font-family: var(--font-body);
  color: var(--text-dark);
  background: var(--cream);
  position:relative;
}
h1,h2,h3{ font-family: var(--font-titre); }
a{ text-decoration:none; color:inherit; }
ul{ list-style:none; }
img{ max-width:100%; display:block; }

.eyebrow{
  font-size:0.72rem;
  letter-spacing:0.3em;
  text-transform:uppercase;
  color: var(--garnet);
  font-weight:600;
  margin-bottom:12px;
  display:block;
}

/* ============ NAVBAR — transparent, moderne, sans logo ============ */
.navbar{
  position:fixed;
  top:0; left:0; right:0;
  z-index:1000;
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:20px 6%;
  background: rgba(251, 247, 242, 0.92);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border-bottom: 1px solid rgba(110, 20, 35, 0.06);
  gap:20px;
  transition: all 0.3s ease;
}
.navbar.scrolled{
  background: rgba(251, 247, 242, 0.96);
  box-shadow: 0 4px 30px rgba(28,19,21,0.06);
  padding: 14px 6%;
}
.brand-signature{
  display:flex;
  align-items:center;
  gap:0;
  font-family: var(--font-titre);
  font-size:2.4rem;
  font-style:normal;
  font-weight:700;
  letter-spacing:0.04em;
  line-height:1;
  min-width:0;
  flex:1 1 auto;
  overflow:hidden;
}
.brand-signature .brand-text{
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
  min-width:0;
}
.brand-signature .word-dark{ 
  color: var(--nav-text);
  background: linear-gradient(135deg, #1C1315 0%, #6E1423 60%, #C7A567 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.brand-signature .word-green{ 
  color: var(--garnet);
  background: linear-gradient(135deg, #6E1423 0%, #8C1F2E 50%, #C7A567 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.nav-links{
  display:flex;
  gap:34px;
  align-items:center;
  overflow-x:auto;
  scrollbar-width:none;
  -ms-overflow-style:none;
}
.nav-links::-webkit-scrollbar{ display:none; }
.nav-links a{
  font-size:0.86rem;
  font-weight:500;
  letter-spacing:0.03em;
  color: var(--text-dark);
  white-space:nowrap;
  flex-shrink:0;
  position:relative;
  padding:4px 0;
  transition:color 0.3s ease;
}
.nav-links a::after{
  content:'';
  position:absolute;
  bottom:-2px; left:0;
  width:0; height:2px;
  background: var(--garnet);
  transition:width 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}
.nav-links a:hover::after{ width:100%; }
.nav-links a:hover{ color: var(--garnet); }
.nav-cta{
  background: var(--garnet);
  color: var(--white) !important;
  padding:10px 26px;
  border-radius:30px;
  font-weight:600;
  transition: all 0.3s ease;
}
.nav-cta::after{ display:none; }
.nav-cta:hover{
  background: var(--garnet-2);
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(110,20,35,0.25);
  color: var(--white) !important;
}

/* ============ HERO — layered offset panel behind the video ============ */
.hero{
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:flex-start;
  position:relative;
  padding:150px 6% 90px;
  background:
    radial-gradient(circle at 10% 15%, rgba(110,20,35,0.05), transparent 40%),
    radial-gradient(circle at 90% 85%, rgba(199,165,103,0.08), transparent 45%),
    var(--cream);
}
.hero-inner{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:50px;
  max-width:1220px;
  width:100%;
}
.hero-text{ max-width:480px; }
.hero-text .eyebrow{ font-size:0.8rem; }
.hero-text h1{
  font-family: var(--font-titre);
  font-size:4.2rem;
  font-weight:700;
  font-style:normal;
  color: var(--garnet);
  line-height:1.1;
  margin-bottom:20px;
  letter-spacing:0.04em;
  text-shadow: 0 2px 15px rgba(110,20,35,0.08);
  background: linear-gradient(135deg, #6E1423 0%, #8C1F2E 40%, #C7A567 80%, #6E1423 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.hero-text .doctor-name{
  font-size:1.1rem;
  font-weight:600;
  color: var(--text-dark);
  margin-bottom:18px;
}
.hero-text p.desc{
  font-size:1rem;
  color: var(--text-soft);
  line-height:1.7;
  margin-bottom:32px;
  max-width:420px;
}
.hero-cta-row{ display:flex; gap:16px; flex-wrap:wrap; }
.btn-primary{
  background: var(--garnet);
  color: var(--white);
  padding:15px 32px;
  border-radius:40px;
  font-weight:700;
  font-size:0.92rem;
  letter-spacing:0.02em;
  box-shadow: var(--shadow-soft);
  transition: transform 0.3s ease;
}
.btn-primary:hover{ transform:translateY(-3px); }
.btn-secondary{
  border:2px solid var(--garnet);
  color: var(--garnet);
  padding:13px 30px;
  border-radius:40px;
  font-weight:700;
  font-size:0.92rem;
}

.hero-video-block{ position:relative; width:400px; max-width:100%; flex-shrink:0; }
.hero-video-block::before{
  content:'';
  position:absolute;
  top:-30px; right:-30px;
  width:100%; height:100%;
  background: var(--garnet);
  border-radius: 50px;
  z-index:0;
}
.hero-video-block::after{
  content:'';
  position:absolute;
  bottom:-24px; left:-24px;
  width:130px; height:130px;
  border:3px solid var(--gold);
  border-radius:50%;
  z-index:0;
}
.hero-video-block video{
  position:relative;
  z-index:1;
  width:100%;
  height:480px;
  object-fit:cover;
  display:block;
  border-radius:50px;
  border:8px solid var(--white);
  box-shadow: var(--shadow-soft);
}

/* ============ SECTIONS — all white cards, left-aligned bold black titles ============ */
.section-wrap{ padding:50px 6% 10px; }
.section-card{
  max-width:1200px;
  margin:0 auto 55px;
  background: var(--white);
  border-radius: var(--radius-lg);
  padding:65px 6%;
  box-shadow: var(--shadow-soft);
}
.section-head{ text-align:left; max-width:640px; margin:0 0 46px; }
.section-head h2{
  font-family: var(--font-titre);
  font-size:3.4rem;
  font-weight:700;
  font-style:normal;
  color: var(--garnet);
  letter-spacing:0.04em;
  text-shadow: 0 2px 15px rgba(110,20,35,0.06);
  background: linear-gradient(135deg, #6E1423 0%, #8C1F2E 40%, #C7A567 80%, #6E1423 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.section-head p{
  color: var(--text-soft);
  margin-top:12px;
  font-size:0.98rem;
  line-height:1.6;
}

/* ---- Services : grille de cartes ---- */
.services-grid{ display:flex; flex-wrap:wrap; justify-content:center; gap:30px; }
.service-card{
  background: var(--white);
  border-radius: var(--radius-md);
  overflow:hidden;
  box-shadow: 0 12px 30px rgba(110,20,35,0.08);
  transition: transform 0.35s ease, box-shadow 0.35s ease;
  flex: 1 1 280px;
  max-width:300px;
}
.service-card:hover{ transform:translateY(-8px); box-shadow:0 20px 40px rgba(110,20,35,0.16); }
.service-photo{ width:100%; height:210px; overflow:hidden; }
.service-photo img{ width:100%; height:100%; object-fit:cover; transition:transform 0.5s ease; }
.service-card:hover .service-photo img{ transform:scale(1.08); }
.service-body{ padding:24px 22px 28px; text-align:left; }
.service-body h3{
  font-family: var(--font-titre);
  font-size:1.5rem;
  font-weight:700;
  font-style:normal;
  color: var(--garnet);
  margin-bottom:12px;
  letter-spacing:0.03em;
  background: linear-gradient(135deg, #6E1423 0%, #C7A567 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.btn-details{
  display:inline-block;
  background: var(--garnet);
  color: var(--white) !important;
  padding:9px 22px;
  border-radius:30px;
  font-size:0.8rem;
  font-weight:700;
  margin-bottom:14px;
  border:none;
  cursor:pointer;
  font-family: var(--font-body);
  -webkit-text-fill-color: white;
}
.service-body p{ font-size:0.88rem; color:var(--text-soft); line-height:1.6; }

/* ---- Tarifs ---- */
.tarifs-list{ display:flex; flex-direction:column; gap:0; max-width:720px; margin:0 auto; }
.tarif-row{
  display:flex; justify-content:space-between; align-items:baseline;
  padding:18px 6px;
  border-bottom:1px dashed rgba(110,20,35,0.2);
}
.tarif-row:last-child{ border-bottom:none; }
.tarif-row .tarif-name{ font-family:var(--font-titre); font-weight:700; font-size:1.15rem; color:var(--text-dark); }
.tarif-row .tarif-price{ font-weight:700; color:var(--garnet); white-space:nowrap; padding-left:16px; }
.tarif-row .tarif-price.placeholder{ color:var(--text-soft); font-weight:500; font-style:italic; font-size:0.85rem; }
.tarif-row .tarif-price .old-price{ text-decoration:line-through; color:var(--text-soft); font-size:0.78rem; font-weight:400; margin-right:8px; }
.tarif-pack{ padding:16px 6px; border-bottom:1px dashed rgba(110,20,35,0.2); }
.tarif-pack .tarif-name{ font-family:var(--font-titre); font-weight:700; font-size:1.15rem; color:var(--text-dark); display:block; margin-bottom:10px; }
.tarif-pack .pack-row{ display:flex; justify-content:space-between; font-size:0.88rem; padding:4px 0; }
.tarif-pack .pack-row .old-price{ text-decoration:line-through; color:var(--text-soft); font-size:0.78rem; margin-right:8px; }
.tarif-pack .pack-row .new-price{ color:var(--garnet); font-weight:700; }

/* ---- Gallery : simple carrousel d'images (les photos contiennent déjà avant/après) ---- */
.gallery-wrap{ position:relative; }
.gallery-track{
  display:flex;
  gap:26px;
  overflow-x:auto;
  scroll-snap-type: x mandatory;
  scrollbar-width:none;
  -ms-overflow-style:none;
  padding-bottom:6px;
}
.gallery-track::-webkit-scrollbar{ display:none; }
.gallery-item{
  flex:0 0 320px;
  scroll-snap-align:start;
  background: var(--cream);
  border-radius: var(--radius-md);
  overflow:hidden;
  box-shadow: 0 12px 26px rgba(110,20,35,0.08);
}
.gallery-item img{ width:100%; height:340px; object-fit:cover; display:block; cursor:pointer; transition: transform 0.4s ease; }
.gallery-item img:hover{ transform:scale(1.03); }

.lightbox-overlay{
  display:none;
  position:fixed; inset:0;
  background: rgba(17,10,11,0.94);
  z-index:3000;
  align-items:center;
  justify-content:center;
  padding:24px;
}
.lightbox-overlay.active{ display:flex; }
.lightbox-overlay img{
  max-width:92vw;
  max-height:88vh;
  border-radius:16px;
  object-fit:contain;
  box-shadow: 0 30px 70px rgba(0,0,0,0.5);
}
.lightbox-close{
  position:absolute;
  top:22px; right:22px;
  width:46px; height:46px;
  border-radius:50%;
  background: rgba(255,255,255,0.12);
  border:1px solid rgba(255,255,255,0.25);
  color: var(--white);
  font-size:1.4rem;
  cursor:pointer;
  display:flex; align-items:center; justify-content:center;
  transition: background 0.3s ease;
}
.lightbox-close:hover{ background: rgba(255,255,255,0.25); }

.gallery-arrow{
  position:absolute;
  top:50%;
  transform:translateY(-50%);
  width:46px; height:46px;
  border-radius:50%;
  background: var(--garnet);
  color:var(--white);
  border:none;
  cursor:pointer;
  font-size:1.2rem;
  display:flex; align-items:center; justify-content:center;
  box-shadow: var(--shadow-soft);
  z-index:5;
}
.gallery-arrow.prev{ left:-20px; }
.gallery-arrow.next{ right:-20px; }

/* ---- Modale de détails ---- */
.modal-overlay{
  display:none;
  position:fixed; inset:0;
  background: rgba(28,19,21,0.65);
  z-index:2000;
  align-items:center;
  justify-content:center;
  padding:20px;
}
.modal-overlay.active{ display:flex; }
.modal-box{
  background: var(--white);
  border-radius: 28px;
  max-width:540px;
  width:100%;
  max-height:82vh;
  overflow-y:auto;
  padding:44px 40px;
  position:relative;
  box-shadow: 0 30px 70px rgba(28,19,21,0.35);
}
.modal-close{
  position:absolute;
  top:18px; right:18px;
  width:36px; height:36px;
  border-radius:50%;
  background: var(--beige);
  border:none;
  cursor:pointer;
  font-size:1.1rem;
  color: var(--garnet);
  display:flex; align-items:center; justify-content:center;
}
.modal-box h3{
  font-family: var(--font-titre);
  font-size:2.2rem;
  font-weight:700;
  font-style:normal;
  color: var(--garnet);
  margin-bottom:8px;
  letter-spacing:0.03em;
  background: linear-gradient(135deg, #6E1423 0%, #C7A567 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.modal-box .modal-sub{ font-size:0.85rem; color:var(--text-soft); margin-bottom:22px; }
.modal-list{ display:flex; flex-direction:column; gap:12px; margin-bottom:22px; }
.modal-list .modal-item{
  display:flex;
  align-items:flex-start;
  gap:12px;
  background: var(--cream);
  border-radius:14px;
  padding:14px 18px;
}
.modal-list .modal-item .dot{
  width:8px; height:8px; border-radius:50%;
  background: var(--garnet);
  margin-top:6px;
  flex-shrink:0;
}
.modal-list .modal-item span{ font-size:0.9rem; color:var(--text-dark); line-height:1.5; }
.modal-box .modal-tarif-link{
  display:inline-block;
  background: var(--garnet);
  color: var(--white) !important;
  padding:11px 26px;
  border-radius:30px;
  font-weight:700;
  font-size:0.88rem;
  -webkit-text-fill-color: white;
}

/* ============ DOCTEUR SECTION ============ */
.docteur-grid{
  display:grid;
  grid-template-columns: 1fr 1.1fr;
  gap:50px;
  align-items:center;
}
.docteur-photo{
  border-radius: var(--radius-md);
  overflow:hidden;
  box-shadow: var(--shadow-soft);
  position:relative;
}
.docteur-photo::after{
  content:'';
  position:absolute;
  bottom:0; left:0; right:0;
  height:40%;
  background: linear-gradient(to top, var(--garnet), transparent);
  opacity:0.08;
  pointer-events:none;
}
.docteur-photo img{
  width:100%;
  height:520px;
  object-fit:cover;
  display:block;
}
.docteur-text{ padding:10px 0; }
.docteur-text .doctor-tag{
  display:inline-block;
  background: var(--beige);
  color: var(--garnet);
  padding:8px 20px;
  border-radius:30px;
  font-weight:600;
  font-size:0.85rem;
  margin-bottom:20px;
}
.docteur-text h3{
  font-family: var(--font-titre);
  font-size:2.6rem;
  font-weight:700;
  font-style:normal;
  color: var(--garnet);
  margin-bottom:6px;
  letter-spacing:0.03em;
  background: linear-gradient(135deg, #6E1423 0%, #C7A567 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.docteur-text .doctor-title{
  font-size:1rem;
  font-weight:500;
  color: var(--garnet);
  margin-bottom:18px;
}
.docteur-text p{
  font-size:1rem;
  color: var(--text-soft);
  line-height:1.8;
  margin-bottom:16px;
}
.docteur-text .doctor-specialites{
  display:flex;
  flex-wrap:wrap;
  gap:10px;
  margin-top:16px;
}
.docteur-text .doctor-specialites span{
  background: var(--cream);
  color: var(--text-dark);
  padding:6px 18px;
  border-radius:20px;
  font-size:0.82rem;
  font-weight:500;
  border:1px solid var(--beige);
}

.contact-grid{ display:grid; grid-template-columns: 1fr 1fr; gap:50px; align-items:stretch; }
.contact-info{ display:flex; flex-direction:column; gap:20px; justify-content:center; }
.contact-item{ display:flex; align-items:center; gap:16px; }
.contact-item .icon-circle{
  width:44px; height:44px; border-radius:50%;
  background: var(--garnet);
  display:flex; align-items:center; justify-content:center;
  flex-shrink:0;
}
.contact-item .icon-circle svg{ width:19px; height:19px; fill:var(--white); }
.contact-item a, .contact-item span.txt{ font-size:0.94rem; color:var(--text-dark); }
.contact-item a:hover{ color: var(--garnet); }

.hours-box{ background: var(--beige); border-radius: var(--radius-md); padding:22px 26px; margin-top:6px; }
.hours-box h4{ font-size:1rem; font-weight:700; color:var(--garnet); margin-bottom:10px; }
.hours-row{ display:flex; justify-content:space-between; font-size:0.88rem; padding:4px 0; color:var(--text-dark); }

.social-row{ display:flex; gap:14px; margin-top:8px; }
.social-row a{
  width:44px; height:44px; border-radius:50%;
  background: var(--beige);
  display:flex; align-items:center; justify-content:center;
  transition: background 0.3s ease, transform 0.3s ease;
}
.social-row a svg{ width:19px; height:19px; fill:var(--garnet); }
.social-row a:hover{ background: var(--garnet); transform:translateY(-4px); }
.social-row a:hover svg{ fill:var(--white); }

.map-frame{ border-radius: var(--radius-md); overflow:hidden; box-shadow: var(--shadow-soft); min-height:340px; }
.map-frame iframe{ width:100%; height:100%; min-height:340px; border:0; }

footer{ text-align:center; padding:36px 6% 30px; color: var(--text-soft); font-size:0.82rem; }
footer .foot-logo{
  font-family: var(--font-titre);
  font-weight:700;
  color: var(--garnet);
  font-size:1.8rem;
  margin-bottom:8px;
  display:block;
  background: linear-gradient(135deg, #6E1423 0%, #C7A567 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

@media (max-width:1024px){
  .contact-grid{ grid-template-columns:1fr; }
  .docteur-grid{ grid-template-columns:1fr; }
  .docteur-photo img{ height:400px; }
}

@media (max-width:860px){
  .hero-inner{ flex-direction:column; }
  .hero-text{ max-width:100%; text-align:left; }
  .hero-video-block{ width:100%; max-width:380px; margin:0 auto; }
  .gallery-arrow.prev{ left:4px; }
  .gallery-arrow.next{ right:4px; }
  .gallery-arrow{ width:38px; height:38px; }
}

@media (max-width:720px){
  .navbar{
    flex-direction:column;
    align-items:center;
    gap:14px;
    padding:16px 5%;
  }
  .brand-signature{ font-size:1.8rem; flex:none; }
  .hero{ padding-top:200px; }
  .nav-links{
    display:flex;
    flex-direction:row;
    flex-wrap:wrap;
    justify-content:center;
    align-items:center;
    gap:10px 18px;
    width:100%;
    overflow-x:visible;
    padding:0;
  }
  .nav-links a{ font-size:0.82rem; }
  .nav-cta{ padding:8px 18px; font-size:0.78rem; }
  .hero-text h1{ font-size:2.8rem; }
  .section-card{ padding:46px 6%; border-radius:24px; }
  .section-head h2{ font-size:2.2rem; }
  .hero-video-block{ width:100%; max-width:380px; margin:0 auto; }
  .hero-video-block video{ width:100%; height:360px; }
  .hero-video-block::before{ border-radius:36px; }
  .hero-video-block::after{ width:80px; height:80px; }

  .gallery-track{
    padding:0 8%;
    scroll-snap-type:x mandatory;
  }
  .gallery-item{ flex:0 0 84%; scroll-snap-align:center; }
  .gallery-item img{ height:320px; }
  .gallery-arrow{ width:40px; height:40px; }
  .gallery-arrow.prev{ left:2px; }
  .gallery-arrow.next{ right:2px; }

  .docteur-photo img{ height:340px; }
  .docteur-text h3{ font-size:2rem; }
}

@media (prefers-reduced-motion: reduce){
  *{ transition:none !important; animation:none !important; }
}

@media (max-width:400px){
  .brand-signature{ font-size:1.4rem; }
  .navbar{ padding:14px 4%; }
  .nav-links{ gap:8px 12px; }
  .nav-links a{ font-size:0.76rem; }
  .gallery-item{ flex:0 0 88%; }
  .gallery-item img{ height:280px; }
  .docteur-photo img{ height:280px; }
  .hero-text h1{ font-size:2.2rem; }
  .section-head h2{ font-size:1.8rem; }
}

</style>
</head>
<body>

<nav class="navbar" id="navbar">
  <a href="#accueil" class="brand-signature">
    <span class="brand-text"><span class="word-dark">Oumnia</span> <span class="word-green">Clinic</span></span>
  </a>
  <ul class="nav-links" id="navLinks">
    <li><a href="#accueil">Accueil</a></li>
    <li><a href="#services">Services</a></li>
    <li><a href="#tarifs">Tarifs</a></li>
    <li><a href="#galerie">Galerie</a></li>
    <li><a href="#docteur">Le Docteur</a></li>
    <li><a href="#contact" class="nav-cta">Contact</a></li>
  </ul>
</nav>

<header class="hero" id="accueil">
  <div class="hero-inner">
    <div class="hero-text">
      <span class="eyebrow">Médecine esthétique &amp; dermatologie</span>
      <h1>Oumnia Clinic</h1>
      <p class="doctor-name">Dr Lynda Oumnia — Sidi Yahia, Alger</p>
      <p class="desc">Épilation laser, soins du visage et injections anti-âge, dans un cadre médical rigoureux et une prise en charge personnalisée.</p>
      <div class="hero-cta-row">
        <a href="https://wa.me/<?= $whatsapp ?>" target="_blank" rel="noopener" class="btn-primary">Prendre rendez-vous</a>
        <a href="#services" class="btn-secondary">Voir nos soins</a>
      </div>
    </div>
    <div class="hero-video-block">
      <video autoplay muted loop playsinline poster="images/clinique.jpg">
        <source src="videos/vd.mp4" type="video/mp4">
      </video>
    </div>
  </div>
</header>

<!-- ============ DOCTEUR SECTION ============ -->
<section class="section-wrap" id="docteur">
  <div class="section-card">
    <div class="section-head">
      <span class="eyebrow">Notre médecin</span>
      <h2>Le Docteur</h2>
      <p>Une expertise médicale au service de votre beauté et de votre bien-être.</p>
    </div>

    <div class="docteur-grid">
      <div class="docteur-photo">
        <img src="images/oumnia.jpg" alt="Dr Lynda Oumnia - Médecin esthétique et nutritionniste">
      </div>
      <div class="docteur-text">
        <span class="doctor-tag">Health/Beauty</span>
        <h3>Dr Lynda Oumnia</h3>
        <p class="doctor-title">Médecin Esthétique | Nutritionniste</p>
        <p>
          Le Dr Lynda Oumnia est une médecin esthétique et nutritionniste passionnée par l'harmonie entre le bien-être intérieur et la beauté extérieure.
        </p>
        <p>
          Forte de plusieurs années d'expérience dans les domaines de la médecine esthétique et de la nutrition, elle accompagne chaque patient avec une approche globale et personnalisée. Son objectif : révéler le meilleur de vous-même, en alliant techniques innovantes et conseils nutritionnels adaptés.
        </p>
        <p>
          Membre de sociétés savantes et en veille permanente sur les dernières avancées médicales, le Dr Oumnia place la sécurité et la satisfaction de ses patients au cœur de sa pratique.
        </p>
        <div class="doctor-specialites">
          <span>Médecine Esthétique</span>
          <span>Nutrition</span>
          <span>Épilation Laser</span>
          <span>Injections Anti-Âge</span>
          <span>Soins de la Peau</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section-wrap" id="services">
  <div class="section-card">
    <div class="section-head">
      <span class="eyebrow">Nos soins</span>
      <h2>Services</h2>
      <p>Des technologies de pointe et des protocoles médicaux adaptés à chaque peau.</p>
    </div>

    <div class="services-grid">

      <div class="service-card">
        <div class="service-photo"><img src="images/epilation-laser.jpg" alt="Épilation définitive au laser"></div>
        <div class="service-body">
          <h3>Épilation Laser</h3>
          <button class="btn-details" onclick="openModal('modal-epilation')">Détails</button>
          <p>Technologie laser DEKA Again Pro (Alexandrite &amp; Nd:YAG) pour une épilation durable, adaptée à tous types de peau. Zones traitées : visage, lèvres, menton, aisselles, corps entier.</p>
        </div>
      </div>

      <div class="service-card">
        <div class="service-photo"><img src="images/electrolyse.jpg" alt="Électrolyse"></div>
        <div class="service-body">
          <h3>Électrolyse</h3>
          <button class="btn-details" onclick="openModal('modal-electrolyse')">Détails</button>
          <p>Traite chaque follicule pileux individuellement grâce à un courant électrique, pour une épilation vraiment définitive sur les zones fines comme les lèvres et le menton.</p>
        </div>
      </div>

      <div class="service-card">
        <div class="service-photo"><img src="images/soins-peau.jpg" alt="Soins de la peau et du visage"></div>
        <div class="service-body">
          <h3>Soins du Visage</h3>
          <button class="btn-details" onclick="openModal('modal-soins')">Détails</button>
          <p>Nettoyage médical profond, peelings et traitement des imperfections cutanées : cicatrices d'acné, hyperpigmentation.</p>
        </div>
      </div>

      <div class="service-card">
        <div class="service-photo"><img src="images/hydrafacial.jpg" alt="Hydrafacial"></div>
        <div class="service-body">
          <h3>Hydrafacial</h3>
          <button class="btn-details" onclick="openModal('modal-hydrafacial')">Détails</button>
          <p>Nettoyage, exfoliation douce et hydratation profonde en une seule séance, pour un teint immédiatement plus lumineux.</p>
        </div>
      </div>

      <div class="service-card">
        <div class="service-photo"><img src="images/botox.jpg" alt="Botox"></div>
        <div class="service-body">
          <h3>Botox</h3>
          <button class="btn-details" onclick="openModal('modal-botox')">Détails</button>
          <p>Injection de toxine botulique pour lisser les rides d'expression et prévenir leur apparition, avec un rendu naturel.</p>
        </div>
      </div>

      <div class="service-card">
        <div class="service-photo"><img src="images/prp.jpg" alt="PRP"></div>
        <div class="service-body">
          <h3>PRP</h3>
          <button class="btn-details" onclick="openModal('modal-prp')">Détails</button>
          <p>Le plasma riche en plaquettes stimule la régénération naturelle de la peau, pour le visage ou la chute de cheveux.</p>
        </div>
      </div>

      <div class="service-card">
        <div class="service-photo"><img src="images/lip-filler.jpg" alt="Lip filler"></div>
        <div class="service-body">
          <h3>Lip Filler</h3>
          <button class="btn-details" onclick="openModal('modal-lipfiller')">Détails</button>
          <p>Acide hyaluronique injecté avec précision pour redessiner et repulper les lèvres, avec un résultat naturel.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============ TARIFS ============ -->
<section class="section-wrap" id="tarifs">
  <div class="section-card">
    <div class="section-head">
      <span class="eyebrow">Investir dans sa peau</span>
      <h2>Tarifs</h2>
      <p>Des soins sur-mesure, à des tarifs transparents.</p>
    </div>

    <div class="tarifs-list">
      <div class="tarif-pack">
        <span class="tarif-name">Électrolyse</span>
        <div class="pack-row"><span>50 séances</span><span><span class="old-price">24 000 DA</span><span class="new-price">18 000 DA</span></span></div>
        <div class="pack-row"><span>100 séances</span><span><span class="old-price">40 000 DA</span><span class="new-price">30 000 DA</span></span></div>
      </div>
      <div class="tarif-row"><span class="tarif-name">Épilation laser</span><span class="tarif-price placeholder">Sur devis</span></div>
      <div class="tarif-row"><span class="tarif-name">Soins de la peau &amp; Visage</span><span class="tarif-price placeholder">Sur devis</span></div>
      <div class="tarif-row"><span class="tarif-name">Hydrafacial</span><span class="tarif-price placeholder">Sur devis</span></div>
      <div class="tarif-row"><span class="tarif-name">Botox</span><span class="tarif-price placeholder">Sur devis</span></div>
      <div class="tarif-row"><span class="tarif-name">PRP</span><span class="tarif-price placeholder">Sur devis</span></div>
      <div class="tarif-row"><span class="tarif-name">Lip Filler</span><span class="tarif-price placeholder">Sur devis</span></div>
    </div>
  </div>
</section>

<!-- ============ GALERIE ============ -->
<section class="section-wrap" id="galerie">
  <div class="section-card">
    <div class="section-head">
      <span class="eyebrow">Résultats</span>
      <h2>Galerie</h2>
      <p>Quelques exemples concrets de nos résultats sur différentes zones.</p>
    </div>

    <div class="gallery-wrap">
      <button class="gallery-arrow prev" onclick="scrollGallery(-1)" aria-label="Précédent">&#8249;</button>

      <div class="gallery-track" id="galleryTrack">
        <div class="gallery-item"><img src="images/img1.jpg" alt="Résultat 1" onclick="openLightbox('images/img1.jpg')"></div>
        <div class="gallery-item"><img src="images/img2.jpg" alt="Résultat 2" onclick="openLightbox('images/img2.jpg')"></div>
        <div class="gallery-item"><img src="images/img3.jpg" alt="Résultat 3" onclick="openLightbox('images/img3.jpg')"></div>
        <div class="gallery-item"><img src="images/img4.jpg" alt="Résultat 4" onclick="openLightbox('images/img4.jpg')"></div>
        <div class="gallery-item"><img src="images/img5.jpg" alt="Résultat 5" onclick="openLightbox('images/img5.jpg')"></div>
        <div class="gallery-item"><img src="images/img6.jpg" alt="Résultat 6" onclick="openLightbox('images/img6.jpg')"></div>
        <div class="gallery-item"><img src="images/img7.jpg" alt="Résultat 7" onclick="openLightbox('images/img7.jpg')"></div>
      </div>

      <button class="gallery-arrow next" onclick="scrollGallery(1)" aria-label="Suivant">&#8250;</button>
    </div>
  </div>
</section>

<!-- ============ LIGHTBOX GALERIE (plein écran) ============ -->
<div class="lightbox-overlay" id="lightboxOverlay">
  <button class="lightbox-close" onclick="closeLightbox()" aria-label="Fermer">&times;</button>
  <img id="lightboxImg" src="" alt="Photo en plein écran">
</div>

<section class="section-wrap" id="contact">
  <div class="section-card">
    <div class="section-head">
      <span class="eyebrow">Nous contacter</span>
      <h2>Contact</h2>
      <p>Pour toute question ou prise de rendez-vous, contactez-nous directement.</p>
    </div>
    <div class="contact-grid">
      <div class="contact-info">
        <div class="contact-item">
          <span class="icon-circle">
            <svg viewBox="0 0 24 24"><path d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.4 0 .8-.2 1L6.6 10.8Z"/></svg>
          </span>
          <a href="tel:<?= str_replace(' ', '', $tel_fixe) ?>"><?= $tel_fixe ?></a>
        </div>
        <div class="contact-item">
          <span class="icon-circle">
            <svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.1c-1.6 0-3.1-.4-4.4-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.1 8.1 0 1 1 12 20.1Zm4.5-6c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1-.2.2-.7.8-.8 1-.2.2-.3.2-.5.1-.2-.1-1-.4-1.9-1.2-.7-.6-1.2-1.4-1.3-1.6-.1-.2 0-.4.1-.5l.4-.4c.1-.1.2-.3.2-.4.1-.2 0-.3 0-.5s-.6-1.5-.8-2c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.2-.9.9-.9 2.2s1 2.5 1.1 2.7c.1.2 2 3 4.7 4.2.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2-.1-.1-.2-.2-.5-.3Z"/></svg>
          </span>
          <a href="https://wa.me/<?= $whatsapp ?>" target="_blank" rel="noopener">WhatsApp — <?= $whatsapp_display ?></a>
        </div>
        <div class="contact-item">
          <span class="icon-circle">
            <svg viewBox="0 0 24 24"><path d="M2 6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6Zm2 0 8 6 8-6"/></svg>
          </span>
          <a href="mailto:<?= $email ?>"><?= $email ?></a>
        </div>
        <div class="contact-item">
          <span class="icon-circle">
            <svg viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
          </span>
          <span class="txt"><?= $adresse ?></span>
        </div>
        <div class="hours-box">
          <h4>Horaires d'ouverture</h4>
          <div class="hours-row"><span>Samedi — Jeudi</span><span>08h30 – 17h00</span></div>
          <div class="hours-row"><span>Vendredi</span><span>Fermé</span></div>
        </div>
        <div class="social-row">
          <a href="<?= $insta_url ?>" target="_blank" rel="noopener" aria-label="Instagram">
            <svg viewBox="0 0 24 24"><path d="M12 2c2.7 0 3.05.01 4.12.06 1.06.05 1.79.22 2.43.47.66.26 1.22.6 1.77 1.15.55.55.9 1.11 1.15 1.77.25.64.42 1.37.47 2.43.05 1.07.06 1.42.06 4.12s-.01 3.05-.06 4.12c-.05 1.06-.22 1.79-.47 2.43a4.9 4.9 0 0 1-1.15 1.77 4.9 4.9 0 0 1-1.77 1.15c-.64.25-1.37.42-2.43.47-1.07.05-1.42.06-4.12.06s-3.05-.01-4.12-.06c-1.06-.05-1.79-.22-2.43-.47a4.9 4.9 0 0 1-1.77-1.15 4.9 4.9 0 0 1-1.15-1.77c-.25-.64-.42-1.37-.47-2.43C2.01 15.05 2 14.7 2 12s.01-3.05.06-4.12c.05-1.06.22-1.79.47-2.43.26-.66.6-1.22 1.15-1.77A4.9 4.9 0 0 1 5.45.53C6.09.28 6.82.11 7.88.06 8.95.01 9.3 0 12 0Zm0 5a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4Zm5.2-8.4a1.2 1.2 0 1 1-2.4 0 1.2 1.2 0 0 1 2.4 0Z" transform="translate(0,2)"/></svg>
          </a>
          <a href="<?= $fb_url ?>" target="_blank" rel="noopener" aria-label="Facebook">
            <svg viewBox="0 0 24 24"><path d="M13.5 21v-7.9h2.7l.4-3.1h-3.1V8.1c0-.9.25-1.5 1.55-1.5H16.7V3.8C16.4 3.8 15.4 3.7 14.3 3.7c-2.3 0-3.9 1.4-3.9 4v2.3H7.7v3.1h2.7V21h3.1Z"/></svg>
          </a>
        </div>
      </div>
      <div class="map-frame">
        <iframe
          src="https://www.google.com/maps?q=36.7404826,3.0408721&z=17&output=embed"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowfullscreen>
        </iframe>
      </div>
    </div>
  </div>
</section>

<!-- ============ MODALES DE DÉTAILS ============ -->

<div class="modal-overlay" id="modal-epilation">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal('modal-epilation')">&times;</button>
    <h3>Épilation Laser</h3>
    <p class="modal-sub">Technologie DEKA Again Pro (Alexandrite &amp; Nd:YAG)</p>
    <div class="modal-list">
      <div class="modal-item"><span class="dot"></span><span>Visage (lèvres, menton, joues)</span></div>
      <div class="modal-item"><span class="dot"></span><span>Aisselles</span></div>
      <div class="modal-item"><span class="dot"></span><span>Bras et jambes</span></div>
      <div class="modal-item"><span class="dot"></span><span>Dos et corps entier</span></div>
      <div class="modal-item"><span class="dot"></span><span>Adapté à tous les types de peau</span></div>
    </div>
    <a href="#tarifs" class="modal-tarif-link" onclick="closeModal('modal-epilation')">Voir les tarifs</a>
  </div>
</div>

<div class="modal-overlay" id="modal-electrolyse">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal('modal-electrolyse')">&times;</button>
    <h3>Électrolyse</h3>
    <p class="modal-sub">Épilation définitive follicule par follicule</p>
    <div class="modal-list">
      <div class="modal-item"><span class="dot"></span><span>Sourcils</span></div>
      <div class="modal-item"><span class="dot"></span><span>Lèvres</span></div>
      <div class="modal-item"><span class="dot"></span><span>Menton</span></div>
      <div class="modal-item"><span class="dot"></span><span>Idéal sur poils clairs ou fins, non traitables au laser</span></div>
    </div>
    <a href="#tarifs" class="modal-tarif-link" onclick="closeModal('modal-electrolyse')">Voir les tarifs</a>
  </div>
</div>

<div class="modal-overlay" id="modal-soins">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal('modal-soins')">&times;</button>
    <h3>Soins du Visage</h3>
    <p class="modal-sub">Protocoles médicaux adaptés à chaque type de peau</p>
    <div class="modal-list">
      <div class="modal-item"><span class="dot"></span><span>Nettoyage médical profond</span></div>
      <div class="modal-item"><span class="dot"></span><span>Peeling</span></div>
      <div class="modal-item"><span class="dot"></span><span>Traitement des cicatrices d'acné</span></div>
      <div class="modal-item"><span class="dot"></span><span>Traitement de l'hyperpigmentation</span></div>
    </div>
    <a href="#tarifs" class="modal-tarif-link" onclick="closeModal('modal-soins')">Voir les tarifs</a>
  </div>
</div>

<div class="modal-overlay" id="modal-hydrafacial">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal('modal-hydrafacial')">&times;</button>
    <h3>Hydrafacial</h3>
    <p class="modal-sub">Un protocole en plusieurs étapes, en une seule séance</p>
    <div class="modal-list">
      <div class="modal-item"><span class="dot"></span><span>Nettoyage en profondeur</span></div>
      <div class="modal-item"><span class="dot"></span><span>Exfoliation douce</span></div>
      <div class="modal-item"><span class="dot"></span><span>Extraction des impuretés</span></div>
      <div class="modal-item"><span class="dot"></span><span>Hydratation intense</span></div>
      <div class="modal-item"><span class="dot"></span><span>Protection et éclat final</span></div>
    </div>
    <a href="#tarifs" class="modal-tarif-link" onclick="closeModal('modal-hydrafacial')">Voir les tarifs</a>
  </div>
</div>

<div class="modal-overlay" id="modal-botox">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal('modal-botox')">&times;</button>
    <h3>Botox</h3>
    <p class="modal-sub">Un rendu naturel, adapté à chaque visage</p>
    <div class="modal-list">
      <div class="modal-item"><span class="dot"></span><span>Rides du front</span></div>
      <div class="modal-item"><span class="dot"></span><span>Pattes d'oie</span></div>
      <div class="modal-item"><span class="dot"></span><span>Rides du lion (entre les sourcils)</span></div>
      <div class="modal-item"><span class="dot"></span><span>Lip flip (légère ouverture du sourire)</span></div>
      <div class="modal-item"><span class="dot"></span><span>Hyperhidrose (transpiration excessive)</span></div>
    </div>
    <a href="#tarifs" class="modal-tarif-link" onclick="closeModal('modal-botox')">Voir les tarifs</a>
  </div>
</div>

<div class="modal-overlay" id="modal-prp">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal('modal-prp')">&times;</button>
    <h3>PRP</h3>
    <p class="modal-sub">Régénération naturelle par plasma riche en plaquettes</p>
    <div class="modal-list">
      <div class="modal-item"><span class="dot"></span><span>PRP visage — éclat et régénération de la peau</span></div>
      <div class="modal-item"><span class="dot"></span><span>PRP cheveux — freine la chute et densifie</span></div>
      <div class="modal-item"><span class="dot"></span><span>PRP cicatrices</span></div>
    </div>
    <a href="#tarifs" class="modal-tarif-link" onclick="closeModal('modal-prp')">Voir les tarifs</a>
  </div>
</div>

<div class="modal-overlay" id="modal-lipfiller">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal('modal-lipfiller')">&times;</button>
    <h3>Lip Filler</h3>
    <p class="modal-sub">Acide hyaluronique, résultat naturel et harmonieux</p>
    <div class="modal-list">
      <div class="modal-item"><span class="dot"></span><span>Volume naturel</span></div>
      <div class="modal-item"><span class="dot"></span><span>Redéfinition du contour des lèvres</span></div>
      <div class="modal-item"><span class="dot"></span><span>Correction d'asymétrie</span></div>
      <div class="modal-item"><span class="dot"></span><span>Hydratation profonde (booster type Protuleep)</span></div>
    </div>
    <a href="#tarifs" class="modal-tarif-link" onclick="closeModal('modal-lipfiller')">Voir les tarifs</a>
  </div>
</div>

<footer>
  <span class="foot-logo">Oumnia Clinic</span>
  &copy; <?= date("Y") ?> — Dr Lynda Oumnia — Tous droits réservés
</footer>

<script>
const navbar = document.getElementById('navbar');

// Effet de scroll pour la navbar transparente
window.addEventListener('scroll', () => {
  if (window.scrollY > 60) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }
});

function scrollGallery(direction){
  const track = document.getElementById('galleryTrack');
  const cardWidth = track.querySelector('.gallery-item').offsetWidth + 26;
  track.scrollBy({ left: direction * cardWidth, behavior: 'smooth' });
}

function openLightbox(src){
  const overlay = document.getElementById('lightboxOverlay');
  document.getElementById('lightboxImg').src = src;
  overlay.classList.add('active');
  document.body.style.overflow = 'hidden';
}
function closeLightbox(){
  document.getElementById('lightboxOverlay').classList.remove('active');
  document.body.style.overflow = '';
}

function openModal(id){
  document.getElementById(id).classList.add('active');
  document.body.style.overflow = 'hidden';
}
function closeModal(id){
  document.getElementById(id).classList.remove('active');
  document.body.style.overflow = '';
}
// ferme la modale si on clique en dehors de la boîte
document.querySelectorAll('.modal-overlay').forEach(overlay => {
  overlay.addEventListener('click', (e) => {
    if (e.target === overlay) closeModal(overlay.id);
  });
});

document.getElementById('lightboxOverlay').addEventListener('click', (e) => {
  if (e.target.id === 'lightboxOverlay') closeLightbox();
});
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') closeLightbox();
});
</script>
</body>
</html>